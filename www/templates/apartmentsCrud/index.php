<h1>Квартиры</h1>
<a href="/apartments/create">Добавить Квартира</a>

<table>
    <tr>
        <th>Количество комнат</th>
        <th>Этаж</th>
        <th>Цена</th>
        <th>Изображения</th>
    </tr>
    <?php foreach($apartments as $apartment):?>
    <tr>
        <td><?=$apartment['room_count']?></td>
        <td><?=$apartment['floor']?></td>
        <td><?=$apartment['price']?></td>
        <td><img src="<?=$apartment['img']?>" alt=""></td>
        <td><a href="/complex/edit/<?=$apartment['id']?>" class="btn btn-primary">Редактировать</a></td>
        <td><a href="/complex/delete/<?=$apartment['id']?>" class="btn btn-primary">Удалить</a></td>
    </tr>
    <?php endforeach;?>
</table>