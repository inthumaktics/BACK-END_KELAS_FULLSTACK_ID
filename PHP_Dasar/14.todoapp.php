<?php

// total array yang disiapkan untuk disimpan
$todos = []; 

if(file_exists('todo.txt')){ // mengecek file todo.txt
    //membaca file todo.txt
    $file = file_get_contents('todo.txt');
    //mengubah format serialize menjadi array
    $todos = unserialize($file);
}


//jika ditemukan todo yang dikirim melalui methode POST
if(isset($_POST['todo']))
{
    $data = $_POST['todo']; // mengambil data yang di input pada form

    $todos[] = [
        'todo' => $data,
        'status' => 0
    ];
    $daftar_matakuliah = serialize($todos);
    saveData($daftar_matakuliah); //redirect halaman
}

//Jika ditemukan $GET_['status']
if (isset($_GET['status'])){
    //ubah status
    $todos[$_GET['key']]['status']=$_GET['status'];
    $daftar_matakuliah = serialize($todos);
    saveData($daftar_matakuliah);
}

//Membuat perintah hapus
if(isset($_GET['hapus'])){
    //hapus data sesuai key yang dipilih
    unset($todos[$_GET['key']]);
    $daftar_matakuliah=serialize($todos);
    saveData($daftar_matakuliah);

}

//Membuat fungsi 
function saveData($daftar_matakuliah){
    file_put_contents('todo.txt', $daftar_matakuliah);
    header('Location:14.todoapp.php');
}


// print_r($todos);
?>


<!-- Membuat Form -->
<h1>Todo Apps</h1>
<form action="" method="POST">
    <label>Daftar Mata Kuliah Semester 4 :</label>
    <input type="text" name="todo">
    <button type="submit">Simpan</button>
</form>

<!-- Membuat List -->
<ul>
    <?php foreach($todos as $key => $value): ?>

    <li>
        <input type="checkbox" name="todo" onclick="window.location.href= '14.todoapp.php?status=<?php echo ($value['status']==1)? '0': '1'; ?>&key=<?php echo $key; ?>'"; <?php if($value['status']==1) echo 'checked'?>>
        <label> 
        <?php 
            if($value['status']==1)
            {
                echo '<del>'.$value['todo'].'</del>';
            }
            else
                {
                    echo $value['todo'];
                }
        ?> 
    
        </label>
        <a href="14.todoapp.php?hapus=1&key=<?php echo $key;?>" onclick= "return confirm('Apakah yakin akan dihapus?')" >hapus</a>
    </li>

    <?php endforeach; ?>
</ul>

