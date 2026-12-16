<?php
class CategoryController extends Controller {
 private CategoryModel $model;
 public function __construct(){$this->model=new CategoryModel();}
 public function index(): void {$this->view('categories/index',['categories'=>$this->model->all()]);}
 public function create(): void {$this->form(null);}
 public function edit(): void {$this->form($this->id());}
 private function form(?int $id): void {$category=$id?$this->model->find($id):null;if($id&&!$category){http_response_code(404);exit('Category not found');}$error='';if($_SERVER['REQUEST_METHOD']==='POST'){$this->csrf();$name=trim($_POST['name']??'');$description=trim($_POST['description']??'');if($name===''||mb_strlen($name)>100)$error='Category name must be 1–100 characters.';else{$this->model->save($id,$name,$description);$this->flash('Category saved successfully.');$this->redirect('categories');}}$this->view('categories/form',compact('category','error'));}
 public function delete(): void {if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;} $this->csrf();$this->model->delete($this->id());$this->flash('Category deleted. Linked products are kept without a category.');$this->redirect('categories');}
}
