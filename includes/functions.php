<?php
const CONTROL_DATE = '2026-11-20';

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Даты в формате ГГГГ-ММ-ДД можно сравнивать как строки.
function dateMark(string $date): string {
    if ($date < CONTROL_DATE) return 'До контрольной даты';
    if ($date > CONTROL_DATE) return 'После контрольной даты';
    return 'В контрольную дату';
}

function stats(array $events): array {
    $count = count($events);
    $sum = 0;
    foreach ($events as $event) $sum += mb_strlen($event['title']);
    return ['count'=>$count, 'average'=>$count ? round($sum / $count, 1) : 0];
}

function card(array $ev): void { ?>
<article class="card"><span class="tag"><?= dateMark($ev['event_date']) ?></span>
<h2><a href="detail.php?id=<?= (int)$ev['id'] ?>"><?= e($ev['title']) ?></a></h2>
<p class="meta">Дата проведения: <time datetime="<?= e($ev['event_date']) ?>"><?= e($ev['event_date']) ?></time></p>
<p class="summary"><?= e($ev['content']) ?></p></article>
<?php }
