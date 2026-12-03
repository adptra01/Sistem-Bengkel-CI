<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $isEdit = !empty($wo); ?>
<form method="post" action="<?= $isEdit ? '/work-orders/'.$wo->id.'/update' : '/work-orders' ?>" class="space-y-4">
<?= csrf_field() ?>
<div class="bg-white p-4 rounded shadow grid md:grid-cols-2 gap-4">
  <div><label class="block text-sm mb-1">Pelanggan</label><select name="customer_id" class="border rounded w-full p-2" required>
    <option value="">Pilih</option><?php foreach($customers as $c): ?><option value="<?= $c->id ?>" <?= old('customer_id', $wo->customer_id ?? '')==$c->id?'selected':'' ?>><?= esc($c->name) ?></option><?php endforeach; ?></select></div>
  <div><label class="block text-sm mb-1">Kendaraan</label><select name="vehicle_id" class="border rounded w-full p-2" required>
    <option value="">Pilih</option><?php foreach($vehicles as $v): ?><option value="<?= $v->id ?>" <?= old('vehicle_id', $wo->vehicle_id ?? '')==$v->id?'selected':'' ?>><?= esc($v->plate_number) ?> - <?= esc($v->brand.' '.$v->model) ?></option><?php endforeach; ?></select></div>
  <div><label class="block text-sm mb-1">Tanggal</label><input type="date" name="work_date" value="<?= esc(old('work_date', $wo->work_date ?? date('Y-m-d'))) ?>" class="border rounded w-full p-2" required></div>
  <div><label class="block text-sm mb-1">Catatan</label><input name="notes" value="<?= esc(old('notes', $wo->notes ?? '')) ?>" class="border rounded w-full p-2"></div>
</div>
<div class="bg-white p-4 rounded shadow" x-data="{services: <?= esc(json_encode(array_values($svcRows ?: [['service_id'=>'','service_name'=>'','qty'=>1,'price'=>0]]))) ?>, parts: <?= esc(json_encode(array_values($partRows ?: [['part_id'=>'','part_name'=>'','qty'=>1,'price'=>0]]))) ?>}">
  <h3 class="font-semibold mb-2">Jasa</h3>
  <template x-for="(s,i) in services" :key="i">
    <div class="grid md:grid-cols-5 gap-2 mb-2">
      <select class="border p-2 rounded md:col-span-2" :name="`services[${i}][service_id]`" x-model="s.service_id" @change="const opt=$event.target.selectedOptions[0]; if(opt){s.service_name=opt.dataset.name; s.price=opt.dataset.price;}">
        <option value="">Pilih jasa</option><?php foreach($services as $ms): ?><option value="<?= $ms->id ?>" data-name="<?= esc($ms->name) ?>" data-price="<?= esc($ms->price) ?>"><?= esc($ms->name) ?></option><?php endforeach; ?></select>
      <input class="border p-2 rounded" placeholder="Nama" :name="`services[${i}][service_name]`" x-model="s.service_name">
      <input type="number" step="0.01" class="border p-2 rounded" placeholder="Qty" :name="`services[${i}][qty]`" x-model="s.qty">
      <div class="flex gap-2"><input type="number" step="0.01" class="border p-2 rounded w-full" placeholder="Harga" :name="`services[${i}][price]`" x-model="s.price"><button type="button" class="px-2 bg-red-100" @click="services.splice(i,1)">x</button></div>
    </div>
  </template>
  <button type="button" class="px-3 py-1 bg-slate-200 rounded" @click="services.push({service_id:'',service_name:'',qty:1,price:0})">+ Jasa</button>
  <h3 class="font-semibold mt-6 mb-2">Sparepart</h3>
  <template x-for="(p,i) in parts" :key="'p'+i">
    <div class="grid md:grid-cols-5 gap-2 mb-2">
      <select class="border p-2 rounded md:col-span-2" :name="`parts[${i}][part_id]`" x-model="p.part_id" @change="const opt=$event.target.selectedOptions[0]; if(opt){p.part_name=opt.dataset.name; p.price=opt.dataset.price;}">
        <option value="">Pilih part</option><?php foreach($parts as $mp): ?><option value="<?= $mp->id ?>" data-name="<?= esc($mp->name) ?>" data-price="<?= esc($mp->sell_price) ?>"><?= esc($mp->name) ?> (stok <?= esc($mp->stock_qty) ?>)</option><?php endforeach; ?></select>
      <input class="border p-2 rounded" placeholder="Nama" :name="`parts[${i}][part_name]`" x-model="p.part_name">
      <input type="number" class="border p-2 rounded" placeholder="Qty" :name="`parts[${i}][qty]`" x-model="p.qty">
      <div class="flex gap-2"><input type="number" step="0.01" class="border p-2 rounded w-full" placeholder="Harga" :name="`parts[${i}][price]`" x-model="p.price"><button type="button" class="px-2 bg-red-100" @click="parts.splice(i,1)">x</button></div>
    </div>
  </template>
  <button type="button" class="px-3 py-1 bg-slate-200 rounded" @click="parts.push({part_id:'',part_name:'',qty:1,price:0})">+ Part</button>
</div>
<div class="flex gap-2"><button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button><a href="/work-orders" class="px-4 py-2 rounded border">Batal</a></div>
</form>
<?= $this->endSection() ?>
