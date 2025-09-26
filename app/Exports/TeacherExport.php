<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class TeacherExport implements FromCollection, WithHeadings
{

    //withHeaders
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'DOB'

        ];
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(): \Illuminate\Support\Collection
    {
        //get session for from and to date
        $all_data = session('alldata');

        if($all_data){
            $only_select_columns = $all_data->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'email' => $item->email,
                    'dob' => $item->dob,
                ];
            });
            return $only_select_columns;

        }else{

            return Teacher::select('id', 'name', 'email','dob')->get();
        }
        //session destroy



    }
}
