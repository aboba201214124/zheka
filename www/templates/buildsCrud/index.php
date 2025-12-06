<h1>Строения</h1>
<a href="/builds/create">Добавить Строения</a>

<table>
    <tr>
        <th>Название</th>
        <th>Кол-во этажей</th>
        <th>День сдачи</th>
    </tr>
    <?php foreach($builds as $build):?>
    <tr>
        <td><?=$build['name']?></td>
        <td><?=$build['floor_counts']?></td>
        <td><?=$build['date_pass']?></td>
        <td><a href="/builds/edit/<?=$build['id']?>" class="btn btn-primary">Редактировать</a></td>
        <td><a href="/builds/delete/<?=$build['id']?>" class="btn btn-primary">Удалить</a></td>
    </tr>
    <?php endforeach;?>
</table>