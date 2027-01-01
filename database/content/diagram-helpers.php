<?php

/*
| Short ways to write the diagram definitions in {level}/diagrams.php. Each returns
| [type, title_vi, caption_vi, definition]; schemas are in resources/diagram-schemas.
|
| $words, $slots and $steps give ids by position (t0, t1, …), and links use those numbers:
|   $words(title, meaning, [[ja, romaji, vi, role, explanation], …], [[from, to, label], …])
|     a sentence word by word; the sentence itself is the words joined together
|   $slots(title, [[ja, romaji|null, vi, role, explanation, example ja?, example vi?], …], links, notes)
|   $steps(title, [ja, romaji, vi], [[ja, romaji, vi, role, explanation], …], links, notes)
*/

/** [id, ja, romaji, vi, role, explanation, particle?, exampleJa?, exampleVi?] */
$term = fn (array $t): array => array_filter([
    'id' => $t[0], 'ja' => $t[1], 'romaji' => $t[2], 'vi' => $t[3], 'role' => $t[4], 'explanation_vi' => $t[5],
    'particle' => $t[6] ?? null,
    'example' => isset($t[7]) ? ['ja' => $t[7], 'vi' => $t[8]] : null,
], fn ($v) => $v !== null);

$links = fn (array $links): array => array_map(fn (array $l) => array_filter(
    ['from' => $l[0], 'to' => $l[1], 'label_vi' => $l[2], 'ja' => $l[3] ?? null], fn ($v) => $v !== null), $links);

$sentence = fn (array $s): array => ['ja' => $s[0], 'romaji' => $s[1], 'vi' => $s[2]];

/** Paths: [label, [ja, romaji, form], [[rule, ja, romaji, form], …]] */
$conjugation = fn (string $title, array $paths, array $notes = []): array => ['conjugation_flow', $title, 'Mỗi hàng là một nhóm, đọc từ trái sang phải.', [
    'paths' => array_map(fn (array $p, int|string $i) => [
        'id' => "p{$i}",
        'label_vi' => $p[0],
        'base' => ['id' => "p{$i}_base", 'ja' => $p[1][0], 'romaji' => $p[1][1], 'label_vi' => $p[1][2]],
        'steps' => array_map(fn (array $s, int|string $j) => [
            'rule_vi' => $s[0],
            'result' => ['id' => "p{$i}_s{$j}", 'ja' => $s[1], 'romaji' => $s[2], 'label_vi' => $s[3]],
        ], $p[2], array_keys($p[2])),
    ], $paths, array_keys($paths)),
    'notes_vi' => $notes,
]];

$structure = fn (string $title, array $slots, array $rel = [], array $notes = []): array => ['grammar_structure', $title, 'Bấm vào từng ô để xem vai trò của nó trong câu.', [
    'slots' => array_map($term, $slots), 'links' => $links($rel), 'notes_vi' => $notes,
]];

$analysis = fn (string $title, array $s, array $tokens, array $rel = []): array => ['sentence_analysis', $title, null, [
    'sentence' => $sentence($s), 'tokens' => array_map($term, $tokens), 'relations' => $links($rel),
]];

$timeline = fn (string $title, array $s, array $events, array $rel, array $notes = []): array => ['timeline', $title, null, [
    'sentence' => $sentence($s), 'events' => array_map($term, $events), 'connectors' => $links($rel), 'notes_vi' => $notes,
]];

/** $arrow: [label_vi, ja] from actor to receiver. */
$flow = fn (string $title, string $caption, array $s, array $actor, array $receiver, array $action, ?array $object, array $arrow, string $subject, string $view): array => ['action_flow', $title, $caption, array_filter([
    'sentence' => $sentence($s), 'actor' => $term($actor), 'receiver' => $term($receiver), 'action' => $term($action),
    'object' => $object === null ? null : $term($object),
    'benefit' => ['label_vi' => $arrow[0], 'ja' => $arrow[1]], 'subject' => $subject, 'perspective_vi' => $view,
], fn ($v) => $v !== null)];

$numbered = fn (array $rows): array => array_map(
    fn (array $r, int|string $i) => ["t{$i}", $r[0], $r[1], $r[2], $r[3], $r[4], null, $r[5] ?? null, $r[6] ?? null], $rows, array_keys($rows));
$byNumber = fn (array $rel): array => array_map(fn (array $l) => ["t{$l[0]}", "t{$l[1]}", ...array_slice($l, 2)], $rel);

$words = fn (string $title, string $vi, array $tokens, array $rel = []): array => $analysis(
    $title,
    [implode(' ', array_column($tokens, 0)).'。', implode(' ', array_column($tokens, 1)).'.', $vi],
    $numbered($tokens), $byNumber($rel),
);
$slots = fn (string $title, array $rows, array $rel = [], array $notes = []): array => $structure($title, $numbered($rows), $byNumber($rel), $notes);
$steps = fn (string $title, array $s, array $events, array $rel, array $notes = []): array => $timeline($title, $s, $numbered($events), $byNumber($rel), $notes);

return [$conjugation, $structure, $analysis, $timeline, $flow, $words, $slots, $steps];
