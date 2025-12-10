<h1>Квартиры</h1>
<a href="/apartments/create">Добавить Квартира</a>

<table>
    <tr>
        <th>Количество комнат</th>
        <th>Этаж</th>
        <th>Цена</th>
        <th>Изображения</th>
        <th>Строение</th>
    </tr>
    <?php foreach($apartments as $apartment):?>
    <tr>
        <td><?=$apartment['room_count']?></td>
        <td><?=$apartment['floor']?></td>
        <td><?=$apartment['price']?></td>
        <td><img src="<?=$apartment['layout_img']?>" alt=""></td>
        <td><?=$apartment['build_name']?></td>
        <?php if($user['admin_level'] >= 1):?>
        <td><a href="/apartments/edit/<?=$apartment['id']?>" class="btn btn-primary">Редактировать</a></td>
        <td><a href="/apartments/delete/<?=$apartment['id']?>" class="btn btn-primary">Удалить</a></td>
        <?php endif?>
    </tr>
    <?php endforeach;?>
</table>