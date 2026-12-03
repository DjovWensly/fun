<?php
declare(strict_types=1);

/**
 * Base class for a server-authoritative game.
 * The whole game state is a plain array stored as JSON in gp_rooms.state.
 * "Seats" are small integers (0,1,2...) identifying players inside a room.
 */
abstract class GameEngine
{
    /**
     * Cards this table has already seen, by deck, kept across games (api.php stores it with the room
     * and sets it before init()). Lets "Tu préfères", Truth or Dare… avoid repeats all evening.
     */
    public $seenAtTable = [];

    protected static function cardId(string $text): string
    {
        return substr(md5(mb_strtolower(trim($text))), 0, 10);
    }

    /**
     * Pick $n cards of $pool (index => text) that this table has not seen recently, remember them
     * in $state['seen'][$deck] and return their indexes. When everything was played, a new cycle
     * starts, still keeping the most recent half aside so nothing comes back right away.
     */
    protected static function pickFresh(array &$state, string $deck, array $pool, int $n = 1): array
    {
        if (!$pool) {
            return [];
        }
        $ids = [];
        foreach ($pool as $i => $text) {
            $ids[$i] = self::cardId((string)$text);
        }
        $seen = array_values($state['seen'][$deck] ?? []);
        $fresh = function () use (&$seen, $ids) {
            $flip = array_flip($seen);
            return array_keys(array_filter($ids, function ($id) use ($flip) {
                return !isset($flip[$id]);
            }));
        };
        $free = $fresh();
        if (count($free) < $n) {
            $seen = array_slice($seen, -intdiv(count(array_unique($ids)), 2));
            $free = $fresh();
            if (count($free) < $n) {
                $seen = [];
                $free = array_keys($ids);
            }
        }
        shuffle($free);
        $pick = array_slice($free, 0, $n);
        foreach ($pick as $i) {
            $seen[] = $ids[$i];
        }
        $state['seen'][$deck] = array_slice($seen, -800);
        return $pick;
    }

    /** min/max players, whether bots can fill seats, whether people can join after start. */
    abstract public function meta(): array;

    /** Allowed/normalised options chosen at room creation. */
    public function options(array $in): array
    {
        return [];
    }

    /** Build the initial state for these seats. */
    abstract public function init(array $seats, array $options): array;

    /** Apply a move from $seat, or throw GameError. */
    abstract public function move(array &$state, int $seat, array $move, bool $isHost): void;

    /** What $seat is allowed to see (hide other players' hands etc.). $seat is null for spectators. */
    abstract public function view(array $state, ?int $seat): array;

    /** Seat whose turn it is, or null when nobody needs to act. Used to drive bots. */
    public function currentSeat(array $state): ?int
    {
        return null;
    }

    /** Make an automatic move for a bot seat. */
    public function botMove(array &$state, int $seat): void
    {
    }

    /**
     * Games with a clock (Dessine et devine) move on by themselves when time runs out.
     * tickDue() is a cheap check run on every poll; tick() then runs with the room locked
     * and returns true if it changed the state.
     */
    public function tickDue(array $state): bool
    {
        return false;
    }

    public function tick(array &$state): bool
    {
        return false;
    }

    /** A player joined while the game is running (only if meta()['joinMidGame']). */
    public function addSeat(array &$state, int $seat): void
    {
    }

    /** A player left while the game is running (only if meta()['joinMidGame']). */
    public function removeSeat(array &$state, int $seat): void
    {
    }

    /**
     * Announce a result for the evening history (api.php stores it with the players' names).
     * winners: seats; ranking: [[seats, score], ...] best first.
     */
    protected static function announce(array &$state, array $winners, array $ranking, string $unit = 'points', bool $draw = false): void
    {
        $state['_events'][] = ['winners' => array_values($winners), 'ranking' => $ranking, 'unit' => $unit, 'draw' => $draw];
    }

    protected static function nextInOrder(array $order, int $seat): int
    {
        $i = array_search($seat, $order, true);
        return $order[($i === false ? 0 : $i + 1) % count($order)];
    }
}
