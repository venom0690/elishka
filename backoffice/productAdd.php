<?php
header('Content-Type: application/json');
include 'config.php';

function clean($coni, $val){return mysqli_real_escape_string($coni, trim($val));}

function convertToWebp($src,$dir,$base,$q=85){
    if(!file_exists($src))return false;
    $info=@getimagesize($src); if($info===false)return false;
    list($w,$h)=$info; $mime=$info['mime'];
    switch($mime){
        case'image/jpeg':$im=@imagecreatefromjpeg($src);break;
        case'image/png':$im=@imagecreatefrompng($src);
            imagepalettetotruecolor($im);imagealphablending($im,true);imagesavealpha($im,true);break;
        case'image/webp':$path=$dir.$base.'.webp';if(!is_dir($dir))mkdir($dir,0755,true);copy($src,$path);return $path;
        default:return false;
    }
    if(!$im)return false;
    $max=1500;if($w>$max||$h>$max){$s=min($max/$w,$max/$h);$nw=(int)($w*$s);$nh=(int)($h*$s);
        $r=imagecreatetruecolor($nw,$nh);imagealphablending($r,false);imagesavealpha($r,true);
        imagecopyresampled($r,$im,0,0,0,0,$nw,$nh,$w,$h);imagedestroy($im);$im=$r;}
    if(!is_dir($dir))mkdir($dir,0755,true);
    $p=$dir.$base.'.webp';imagewebp($im,$p,$q);imagedestroy($im);return $p;
}

try{
    if($_SERVER['REQUEST_METHOD']!=='POST'){echo json_encode(["status"=>"error","message"=>"Invalid request"]);exit;}

    $c=clean($coni,$_POST['category_id']);
    $sc=!empty($_POST['subcategory_id'])?clean($coni,$_POST['subcategory_id']):null;
    $n=clean($coni,$_POST['name']);$sku=clean($coni,$_POST['sku']);
    $p=clean($coni,$_POST['price']);
    $sp=!empty($_POST['strike_price'])?clean($coni,$_POST['strike_price']):null;
    $os=isset($_POST['opening_stock'])?(int)$_POST['opening_stock']:0;
    $ss=clean($coni,$_POST['stock_status']);
    $rp=clean($coni,$_POST['return_policy']);
    $th=clean($coni,$_POST['shipping_threshold']);
    $ch=clean($coni,$_POST['shipping_charge']);
    $usp=clean($coni,$_POST['usp']);
    $desc=clean($coni,$_POST['description']);
    $spec=clean($coni,$_POST['specifications']);
    $rem=clean($coni,$_POST['remarks']);
    $mat=clean($coni,$_POST['material']);
    $pi=isset($_POST['primary_image_index'])?(int)$_POST['primary_image_index']:0;
    $ts=date('Y-m-d H:i:s');

    if(empty($c)||empty($n)||empty($sku)||empty($p)){
        echo json_encode(["status"=>"error","message"=>"Missing required product fields"]);exit;
    }

    $sql=sprintf("INSERT INTO products
      (category_id,subcategory_id,name,sku,price,strike_price,opening_stock,quantity,
       stock_status,return_policy,shipping_threshold,shipping_charge,usp,description,
       specifications,remarks,material,created_at)
      VALUES('%s',%s,'%s','%s','%s',%s,'%d','%d','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s')",
      $c,($sc!==null?"'$sc'":"NULL"),$n,$sku,$p,($sp!==null?"'$sp'":"NULL"),
      $os,$os,$ss,$rp,$th,$ch,$usp,$desc,$spec,$rem,$mat,$ts);

    if(!mysqli_query($coni,$sql)){echo json_encode(["status"=>"error","message"=>"DB error: ".mysqli_error($coni)]);exit;}

    $pid=mysqli_insert_id($coni);$primary=null;$count=0;$thumbs=[];

    if(!empty($_POST['classifications'])){
        foreach($_POST['classifications']as$cid){
            $cid=clean($coni,$cid);
            mysqli_query($coni,"INSERT INTO product_classifications(product_id,classification_id)VALUES('$pid','$cid')");
        }
    }

    if(!empty($_FILES['product_images']['name'][0])){
        $dir="uploads/products/$pid/";if(!is_dir($dir))mkdir($dir,0755,true);
        foreach($_FILES['product_images']['name']as$i=>$fn){
            $tmp=$_FILES['product_images']['tmp_name'][$i];
            $ext=strtolower(pathinfo($fn,PATHINFO_EXTENSION));
            if(!in_array($ext,['jpg','jpeg','png','webp']))continue;
            $base=$sku."_main_".time()."_$i";$path=convertToWebp($tmp,$dir,$base,85);
            if($path){
                $is=($i===$pi)?1:0;
                mysqli_query($coni,"INSERT INTO product_images(product_id,image_path,is_primary)VALUES('$pid','$path','$is')");
                $count++;if($is)$primary=$path;
            }
        }
        if($primary)mysqli_query($coni,"UPDATE products SET image_path='$primary'WHERE id='$pid'");
    }

    if(!empty($_POST['color_hex'])){
        foreach($_POST['color_hex']as$k=>$hex){
            $hex=clean($coni,$hex);$f="color_images_".$k;
            if(empty($_FILES[$f]['name'][0]))continue;
            $t=count($_FILES[$f]['name']);if($t<3||$t>6)continue;
            $nm="Variant ".($k+1);
            mysqli_query($coni,"INSERT INTO product_colors(product_id,color_name,color_hex,is_active,created_at)
                                VALUES('$pid','$nm','$hex',1,NOW())");
            $cid=mysqli_insert_id($coni);
            $dir="uploads/colors/$pid/";if(!is_dir($dir))mkdir($dir,0755,true);
            $first=null;
            foreach($_FILES[$f]['name']as$i=>$fn){
                $tmp=$_FILES[$f]['tmp_name'][$i];
                $ext=strtolower(pathinfo($fn,PATHINFO_EXTENSION));
                if(!in_array($ext,['jpg','jpeg','png','webp']))continue;
                $base=$sku."_color_".($k+1)."_$i";
                $path=convertToWebp($tmp,$dir,$base,85);
                if($path){
                    mysqli_query($coni,"INSERT INTO product_color_images(color_id,image_path)VALUES('$cid','$path')");
                    if($i===0)$first=$path;
                }
            }
            if($first){
                mysqli_query($coni,"UPDATE product_colors SET image_path='$first'WHERE id='$cid'");
                $thumbs[]=$first;
            }
        }
    }

    $cat=mysqli_fetch_assoc(mysqli_query($coni,"SELECT name FROM categories WHERE id='$c'"))['name'];
    $sub=$sc?mysqli_fetch_assoc(mysqli_query($coni,"SELECT name FROM subcategories WHERE id='$sc'"))['name']:'';

    echo json_encode([
        "status"=>"success",
        "message"=>"✅ Product added successfully!",
        "data"=>[
            "category"=>$cat,
            "subcategory"=>$sub,
            "classification"=>!empty($_POST['classifications'])?implode(', ',$_POST['classifications']):"—",
            "name"=>$n,
            "sku"=>$sku,
            "images_count"=>$count,
            "color_variants"=>$thumbs
        ]
    ]);
}catch(Throwable$e){
    file_put_contents('error_log.txt',date('Y-m-d H:i:s')." :: ".$e->getMessage().PHP_EOL,FILE_APPEND);
    echo json_encode(["status"=>"error","message"=>"Server Error. Check error_log.txt"]);
}
?>
