<?php
require __DIR__.'/config/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/rental_kay/index.php#contact');
verify_csrf();
$name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $subject=trim($_POST['subject']??''); $message=trim($_POST['message']??'');
if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || $subject==='' || $message==='') { flash('error','Periksa kembali data pesan Anda.'); redirect('/rental_kay/index.php#contact'); }
$stmt=$conn->prepare('INSERT INTO contact_messages (name,email,subject,message) VALUES (?,?,?,?)'); $stmt->bind_param('ssss',$name,$email,$subject,$message); $stmt->execute();
flash('success','Pesan berhasil dikirim. Terima kasih telah menghubungi Rental Kay.'); redirect('/rental_kay/index.php#contact');
