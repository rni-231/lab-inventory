<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DataController extends Controller
{
  protected string $table = 'inventaris_lab'; // GANTI kalau nama tabel beda

  protected array $skip = ['id', 'created_at', 'updated_at'];

  protected function columns(): array
  {
    $cols = [];
    foreach (Schema::getColumnListing($this->table) as $c) {
      if (in_array($c, $this->skip)) continue;
      try {
        $type = Schema::getColumnType($this->table, $c);
      } catch (\Throwable $e) {
        $type = 'string';
      }
      $cols[$c] = $type;
    }
    return $cols;
  }

  protected function query()
  {
  return DB::table($this->table);
  }

  public function index(Request $request)
  {
  $q = $this->query();
  $cols = $this->columns();

  if ($s = $request->input('q')) {
  $q->where(function ($w) use ($cols, $s) {
  foreach (array_keys($cols) as $i => $c) {
  $i === 0 ? $w->where($c, 'like', "%$s%") : $w->orWhere($c, 'like', "%$s%");
  }
  });
  }

  $rows = $q->paginate(15)->withQueryString();

  return view('admin.inventaris.index', compact('rows', 'cols'));
  }

  public function create()
  {
  return view('admin.inventaris.form', ['cols' => $this->columns(), 'row' => null]);
  }

  public function store(Request $request)
  {
  $data = $this->payload($request);
  $this->query()->insert($data);
  return redirect()->route('admin.inventaris.index')->with('ok', 'Data ditambahkan.');
  }

  public function edit($id)
  {
  $row = $this->query()->where('id', $id)->first();
  abort_if(!$row, 404);
   return view('admin.inventaris.form', ['cols' => $this->columns(), 'row' => $row]);
  }

  public function update(Request $request, $id)
  {
  $data = $this->payload($request);
  $this->query()->where('id', $id)->update($data);
  return redirect()->route('admin.inventaris.index')->with('ok', 'Data diupdate.');
  }

   public function destroy($id)
  {
  $this->query()->where('id', $id)->delete();
  return back()->with('ok', 'Data dihapus.');
  }

  protected function payload(Request $request): array
  {
  $data = [];
  foreach ($this->columns() as $c => $type) {
  if (!$request->has($c)) continue;
    $v = $request->input($c);
  $data[$c] = ($v === '' || $v === null) ? null : $v;
  }
  return $data;
  }
}