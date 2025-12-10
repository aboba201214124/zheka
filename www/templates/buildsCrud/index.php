<h1>Строения</h1>
<a class="action-nav" href="/builds/create">Добавить</a>

<table class="table">
    <thead>
        <tr>
            <th>Название</th>
            <th>Кол-во этажей</th>
            <th>День сдачи</th>
            <th>ЖК</th>
            <th colspan="2">Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($builds as $build):?>
        <tr>
            <td><?=$build['name']?></td>
            <td><?=$build['floor_count']?></td>
            <td><?=$build['date_pass']?></td>
            <td><?=$build['complex_name']?></td>
        <?php if($user['admin_level'] >= 1):?>
            <td><a href="/builds/edit/<?=$build['id']?>" class="btn btn-primary">Редактировать</a></td>
            <td><a href="/builds/delete/<?=$build['id']?>" class="btn btn-primary">Удалить</a></td>
        <?php endif?>
        </tr>
    <?php endforeach;?>
    </tbody>
</table>