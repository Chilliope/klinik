<?php
function e($v):string{return htmlspecialchars((string)($v??''),ENT_QUOTES,'UTF-8');}
function rupiah($v):string{return 'Rp '.number_format((float)$v,0,',','.');}
function tanggal_id($v):string{if(!$v)return '-';$b=[1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];$t=strtotime($v);return date('j',$t).' '.$b[(int)date('n',$t)].' '.date('Y',$t);}
function pesan($t,$i):void{$_SESSION['flash']=['tipe'=>$t,'isi'=>$i];}
function tampilkan_pesan():void{if(empty($_SESSION['flash']))return;$f=$_SESSION['flash'];unset($_SESSION['flash']);echo '<div class="alert alert-'.e($f['tipe']).'">'.e($f['isi']).'</div>';}
function catat_log($db,$t,$a,$id):void{try{$s=$db->prepare('INSERT INTO log_aktivitas (nama_tabel,jenis_aktivitas,id_data,waktu_aktivitas,user_pelaku,user_login) VALUES (?,?,?,NOW(),?,?)');$s->execute([$t,$a,(string)$id,'Administrator','admin']);}catch(Throwable $e){}}
function label_status($s):string{$c=['Menunggu'=>'warning','Selesai'=>'info','Lunas'=>'success','Batal'=>'danger'][$s]??'neutral';return '<span class="status status-'.$c.'">'.e($s).'</span>';}
