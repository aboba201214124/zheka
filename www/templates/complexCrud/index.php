<h1>Жилые комплексы</h1>
<a href="/complex/create">Добавить ЖК</a>

<table>
    <tr>
        <th>Название</th>
        <th>Адресс</th>
        <th>Координаты</th>
    </tr>
    <?php foreach($complexs as $complex):?>
    <tr>
        <td><?=$complex['name']?></td>
        <td><?=$complex['address']?></td>
        <td><?=$complex['coordinates']?></td>
        <td><a href="/complex/edit/<?=$complex['id']?>" class="btn btn-primary">Редактировать</a></td>
        <td><a href="/complex/delete/<?=$complex['id']?>" class="btn btn-primary">Удалить</a></td>
    </tr>
    <?php endforeach;?>
</table>