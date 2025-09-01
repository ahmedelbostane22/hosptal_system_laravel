<?php
namespace App\Interface\Sections;


use Illuminate\Database\Eloquent\Model;

/**
* Interface SectionsRepositoryInterface
* @package App\Repositories
*/
interface SectionsRepositoryInterface
{

public function index();
public function store($request);

public function update($request);

public function destroy($request);
public function show($id);


}


















?>
