<h1>Жилые комплексы</h1>
<a class="action-nav" href="/complex/create">Добавить</a>
<table class="table">
    <thead>
        <tr>
            <th>Название</th>
            <th>Адрес</th>
            <th>Координаты</th>
            <th colspan="2">Действия</th>
        </tr>
    </thead>
    <?php foreach($complexs as $complex):?>
    <tr>
        <td><?=$complex['name']?></td>
        <td><?=$complex['address']?></td>
        <td><?=$complex['coordinates']?></td>
        <?php if($user['admin_level'] >= 1):?>
        <td><a href="/complex/edit/<?=$complex['id']?>" class="btn btn-primary">Редактировать</a></td>
        <td><a href="/complex/delete/<?=$complex['id']?>" class="btn btn-primary">Удалить</a></td>
        <?php endif?>
    </tr>
    <?php endforeach;?>
</table>