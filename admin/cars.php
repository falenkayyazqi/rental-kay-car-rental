<?php
require __DIR__.'/../config/config.php';require_role('admin');
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $id=(int)($_POST['id']??0);
 $action=$_POST['action']??'status';
 if($id>0 && $action==='delete'){
   try {
     $stmt=$conn->prepare('DELETE FROM cars WHERE id=?');
     $stmt->bind_param('i',$id);
     $stmt->execute();
     flash('success','Kendaraan berhasil dihapus.');
   } catch(mysqli_sql_exception $e) {
     flash('error','Kendaraan tidak dapat dihapus karena sudah memiliki riwayat booking. Ubah status menjadi inactive.');
   }
 } else {
   $status=$_POST['status']??'';
   if($id>0&&in_array($status,['available','maintenance','inactive'],true)){
     $stmt=$conn->prepare('UPDATE cars SET status=? WHERE id=?');
     $stmt->bind_param('si',$status,$id);
     $stmt->execute();
     flash('success','Status kendaraan diperbarui.');
   }
 }
 redirect('/rental_kay/admin/cars.php');
}
$rows=$conn->query('SELECT * FROM cars ORDER BY created_at DESC')->fetch_all(MYSQLI_ASSOC);$pageTitle='Manajemen Mobil';require __DIR__.'/../includes/header.php';?>
<section class="dashboard"><div class="container"><div class="page-title"><div><span class="section-kicker">Admin</span><h1>Manajemen mobil</h1><p>Kelola katalog dan ketersediaan kendaraan.</p></div><a class="btn btn-primary" href="/rental_kay/admin/car_form.php">+ Tambah mobil</a></div><div class="panel"><div class="table-wrap"><table><thead><tr><th>Mobil</th><th>Kategori</th><th>Kursi</th><th>Harga/hari</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['brand'].' '.$r['name'])?></td><td><?=e($r['category'])?></td><td><?=(int)$r['seats']?></td><td><?=rupiah((float)$r['price_per_day'])?></td><td><?=e($r['status'])?></td><td><div class="form-actions"><a class="btn btn-outline btn-small" href="/rental_kay/admin/car_form.php?id=<?=(int)$r['id']?>">Edit</a><form method="post" onsubmit="return confirm('Hapus kendaraan ini?')" style="display:inline"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><input type="hidden" name="action" value="delete"><button class="btn btn-small" type="submit" style="background:#a3332b;color:#fff">Hapus</button></form></div></td></tr><?php endforeach;?></tbody></table></div></div></div></section>
<?php require __DIR__.'/../includes/footer.php';?>
