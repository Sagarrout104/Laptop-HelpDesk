<?php
namespace App\Imports;
use App\Models\Laptop;
use App\Models\Block;
use App\Models\District;
use App\Models\ImportLog;
use App\Models\ImportErrorLog;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
class LaptopsImport implements ToCollection,WithHeadingRow {
 public int $successCount=0; public int $failedCount=0; private ?ImportLog $log=null;
 public function __construct(private int $userId){}
 public function collection(Collection $rows){
  $this->log=ImportLog::create(['imported_by'=>$this->userId,'file_name'=>'uploaded-laptop-sheet','total_rows'=>$rows->count(),'import_status'=>'processing']);
  foreach($rows as $index=>$row){
   $data=$row->toArray();$v=Validator::make($data,['laptop_code'=>'required|string|max:100|unique:laptops,laptop_code','laptop_name'=>'required|string|max:150','district'=>'required|string','block'=>'required|string','serial_number'=>'nullable|string|max:150']);
   $district=District::where('name',$data['district']??'')->first();
   $block=$district?Block::where('district_id',$district->id)->where('name',$data['block']??'')->first():null;
   if(!$district || !$block) $v->errors()->add('block','District or block does not match master data.');
   if($v->fails()){
    $this->failedCount++;
    ImportErrorLog::create(['import_log_id'=>$this->log->id,'row_number'=>$index+2,'laptop_code'=>$data['laptop_code']??null,'error_message'=>implode('; ',$v->errors()->all()),'row_data'=>$data,'created_at'=>now()]);
    continue;
   }
   Laptop::create(['laptop_code'=>$data['laptop_code'],'laptop_name'=>$data['laptop_name'],'model'=>$data['model']??null,'serial_number'=>$data['serial_number']??null,'manufacturer'=>$data['manufacturer']??null,'block_id'=>$block->id,'asset_status'=>$data['asset_status']??'Active','created_by'=>$this->userId]);
   $this->successCount++;
  }
  $this->log->update(['success_count'=>$this->successCount,'failed_count'=>$this->failedCount,'import_status'=>$this->failedCount?'completed_with_errors':'completed']);
 }
}
