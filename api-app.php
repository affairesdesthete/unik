<?php $pageTitle = 'Мероприятия без перезагрузки'; require 'includes/header.php'; ?>
<h1>Мероприятия без перезагрузки</h1>
<p id="api-status" role="status" aria-live="polite"></p>
<button type="button" id="load">Загрузить записи</button>
<div id="api-list"></div>
<h2>Добавить запись</h2>
<form class="form" id="add-form">
<label>Название<input name="title" required minlength="3" maxlength="120"></label>
<label>Описание<textarea name="content" required minlength="20" maxlength="3000"></textarea></label>
<label>Дата проведения<input type="date" name="event_date" required min="2026-01-01" max="2027-12-31"></label>
<button>Добавить</button>
</form>
<script src="api-app.js"></script>
<?php require 'includes/footer.php';
