<?php
class ProductController extends Controller {
 private ProductModel $model;
 public function __construct(){$this->model=new ProductModel();}
 public function index(): void {$q=trim($_GET['q']??'');$cat=max(0,(int)($_GET['category']??0));[$products,$total,$pages,$page]=$this->model->listing($q,$cat,(int)($_GET['page']??1));$categories=(new CategoryModel())->all();$this->view('products/index',compact('products','total','pages','page','q','cat','categories'));}
 public function create(): void {$this->form(null);}
 public function edit(): void {$this->form($this->id());}
 private function form(?int $id): void {
  $product=$id?$this->model->find($id):null;if($id&&!$product){http_response_code(404);exit('Product not found');}$categories=(new CategoryModel())->all();$error='';
  if($_SERVER['REQUEST_METHOD']==='POST'){$this->csrf();$name=trim($_POST['name']??'');$description=trim($_POST['description']??'');$price=$_POST['price']??'';$cat=(int)($_POST['category_id']??0);$categoryId=$cat?:null;$validIds=array_map(fn($c)=>(int)$c['id'],$categories);
   if($name===''||mb_strlen($name)>200)$error='Product name must be 1–200 characters.';
   elseif(!is_numeric($price)||(float)$price<0||(float)$price>99999999.99)$error='Enter a valid non-negative price.';
   elseif($categoryId&&!in_array($categoryId,$validIds,true))$error='Choose a valid category.';
   else {
    $image=$product['image']??null;
    if(isset($_FILES['image'])&&$_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){$f=$_FILES['image'];if($f['error']!==UPLOAD_ERR_OK||$f['size']>2*1024*1024||$f['size']<=0)$error='Image must be under 2 MB.';else{$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$types=['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif'];if(!in_array(strtolower(pathinfo($f['name'],PATHINFO_EXTENSION)),['jpg','jpeg','png','gif'],true)||!isset($types[$mime])||!getimagesize($f['tmp_name']))$error='Only valid JPEG, PNG, or GIF images are allowed.';else{$image=bin2hex(random_bytes(16)).'.'.$types[$mime];if(!move_uploaded_file($f['tmp_name'],__DIR__.'/../../public/uploads/'.$image)){$error='Unable to save image.';$image=$product['image']??null;}}}}
    if(!$error){$this->model->save($id,['name'=>$name,'description'=>$description,'price'=>number_format((float)$price,2,'.',''),'category_id'=>$categoryId,'image'=>$image]);if($product&&!empty($product['image'])&&$image!==$product['image'])@unlink(__DIR__.'/../../public/uploads/'.$product['image']);$this->flash('Product saved successfully.');$this->redirect('products');}
   }
  }
  $this->view('products/form',compact('product','categories','error'));
 }
 public function delete(): void {if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}$this->csrf();$product=$this->model->find($this->id());if($product){$this->model->delete((int)$product['id']);if($product['image'])@unlink(__DIR__.'/../../public/uploads/'.$product['image']);}$this->flash('Product deleted.');$this->redirect('products');}
}
