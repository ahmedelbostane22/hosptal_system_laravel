<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

use App\Interface\Sections\SectionsRepositoryInterface;

use Illuminate\Http\Request;
class SectionController extends Controller
{

    private $Sections;

    public function __construct(SectionsRepositoryInterface $Sections)
    {
        $this->Sections = $Sections;
    }

    public function index()
    {
      return  $this->Sections->index();

    }

    public function show($id)
    {
       return $this->Sections->show($id);
    }


    public function store(Request $request)
    {


        $validatedData = $request->validate([
            'name' => 'required|unique:section_translations|max:255',


        ],[

            'name.required' =>'يرجي ادخال اسم القسم',
            'name.unique' =>'اسم القسم مسجل مسبقا',



        ]);


        return $this->Sections->store($request);
    }


    public function update(Request $request)
    {
        return $this->Sections->update($request);
    }


    public function destroy(Request $request)
    {
        return $this->Sections->destroy($request);
    }





}
