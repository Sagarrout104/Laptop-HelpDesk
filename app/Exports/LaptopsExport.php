<?php
namespace App\Exports;
use App\Models\Laptop;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
class LaptopsExport implements FromQuery,WithHeadings,WithMapping {
 public function __construct(private array $filters=[]){}
 public function query(){
  return Laptop::query()->with(['block.district','activeAssignment.user'])
   ->when($this->filters['district_id']??null,fn($q,$v)=>$q->whereHas('block',fn($b)=>$b->where('district_id',$v)))
   ->when($this->filters['block_id']??null,fn($q,$v)=>$q->where('block_id',$v))
   ->when($this->filters['laptop_code']??null,fn($q,$v)=>$q->where('laptop_code','like',"%{$v}%"));
 }
 public function headings(): array {return ['Laptop ID','Laptop Name','Model','Serial Number','District','Block','Assigned Employee','Assignment Status','Asset Status'];}
 public function map($l): array {return [$l->laptop_code,$l->laptop_name,$l->model,$l->serial_number,$l->block?->district?->name,$l->block?->name,$l->activeAssignment?->user?->name,$l->activeAssignment?'Assigned':'Unassigned',$l->asset_status];}
}
