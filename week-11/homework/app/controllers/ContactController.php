<?php
class ContactController {
    private ContactModel $model;
    private array $groups=['Family','Friends','Work','Other','General'];
    public function __construct(){ $this->model=new ContactModel(); }
    private function view(string $name,array $vars=[]): void { extract($vars); require dirname(__DIR__).'/views/contacts/'.$name.'.php'; }
    private function go(string $message): void { $_SESSION['flash_message']=$message; header('Location: index.php');exit; }
    private function id(): int { return filter_var($_GET['id']??null,FILTER_VALIDATE_INT) ?: 0; }
    private function missing(): void { http_response_code(404); echo 'Contact not found. <a href="index.php">Go back</a>'; }
    private function fields(): array { return [
        'name'=>trim($_POST['name']??''), 'email'=>trim($_POST['email']??''),
        'phone'=>trim($_POST['phone']??''), 'group_name'=>$_POST['group_name']??'General',
        'notes'=>trim($_POST['notes']??'')]; }
    private function validate(array $d,int $id=0): array {
        $errors=[];
        if ($d['name']==='' || mb_strlen($d['name'])>100) $errors[]='Name is required (max 100 characters).';
        if (!filter_var($d['email'],FILTER_VALIDATE_EMAIL) || strlen($d['email'])>150) $errors[]='Enter a valid email (max 150 characters).';
        if (strlen($d['phone'])>20) $errors[]='Phone is too long.';
        if (!in_array($d['group_name'],$this->groups,true)) $errors[]='Invalid group.';
        if (!$errors && $this->model->emailExists($d['email'],$id)) $errors[]='This email already exists.';
        return $errors;
    }
    public function index(): void {
        $search=trim($_GET['search']??'');$sort=$_GET['sort']??'created_at';$order=$_GET['order']??'DESC';
        if (!in_array($sort,['name','email','group_name','created_at'],true)) $sort='created_at';
        $order=strtoupper($order)==='ASC'?'ASC':'DESC';
        $this->view('index',['contacts'=>$this->model->all($search,$sort,$order),'total'=>$this->model->count(),'search'=>$search,'sort'=>$sort,'order'=>$order]);
    }
    public function create(): void { $this->view('form',['title'=>'Add New Contact','action'=>'create','contact'=>['name'=>'','email'=>'','phone'=>'','group_name'=>'General','notes'=>''],'groups'=>$this->groups,'errors'=>[]]); }
    public function store(): void {
        $d=$this->fields();$errors=$this->validate($d);
        if (!$errors) { try { $this->model->create($d);$this->go('Contact added successfully!'); }
            catch(PDOException $e){error_log($e->getMessage());$errors[]=$e->getCode()==='23000'?'This email already exists.':'Unable to save contact.';} }
        $this->view('form',['title'=>'Add New Contact','action'=>'create','contact'=>$d,'groups'=>$this->groups,'errors'=>$errors]);
    }
    public function edit(): void { $id=$this->id();$contact=$this->model->find($id);if (!$contact){$this->missing();return;}
        $this->view('form',['title'=>'Edit Contact','action'=>'edit&id='.$id,'contact'=>$contact,'groups'=>$this->groups,'errors'=>[]]); }
    public function update(): void { $id=$this->id();if (!$this->model->find($id)){$this->missing();return;}
        $d=$this->fields();$errors=$this->validate($d,$id);
        if (!$errors) { try {$this->model->update($id,$d);$this->go('Contact updated successfully!');}
            catch(PDOException $e){error_log($e->getMessage());$errors[]=$e->getCode()==='23000'?'This email already exists.':'Unable to update contact.';} }
        $this->view('form',['title'=>'Edit Contact','action'=>'edit&id='.$id,'contact'=>$d,'groups'=>$this->groups,'errors'=>$errors]);
    }
    public function confirmDelete(): void { $contact=$this->model->find($this->id());if (!$contact){$this->missing();return;}$this->view('delete',['contact'=>$contact]); }
    public function destroy(): void { $id=$this->id();if (!$this->model->find($id)){$this->missing();return;}$this->model->delete($id);$this->go('Contact deleted successfully!'); }
}
