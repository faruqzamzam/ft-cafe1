<?php

    $title = 'Dashboard';

    ob_start();
?>

<div class="page-heading">
    <h4>Inventaris - Manajemen Stok Bahan Baku</h4>
</div>
<div class="page-content">
    <section class="row">
        <!-- Center/Main -->
        <div class="col-12 col-lg-9">
            <!-- Table 1 -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Informasi Bahan Baku Produk Minuman</h4>
                        </div>
                            <div class="card-body px-2">
                                <div class="table-responsive datatable-minimal">
                                    <table class="table custom-datatable">
                                        <thead>
                                            <tr>
                                            <th class="text-nowrap" style="min-width: 7rem;">Item ID</th>
                                            <th class="text-nowrap" style="min-width: 25rem;">Nama Bahan</th>
                                            <th class="text-nowrap">Jumlah Stok</th>
                                            <th class="text-nowrap">Nilai Bahan</th>
                                            <th class="text-nowrap">Status </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">CF-001</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Biji Kopi Arabica</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">300 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">CF-002</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Biji Kopi Robusta</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">300 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">IN-001</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Susu UHT Ultra</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">10 (liter)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 120,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">IN-002</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Gula Aren Sirup</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">10 (liter)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 120,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">IN-003</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Matcha Powder</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">700 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 140,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            

                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <!-- Table 2 -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Informasi Bahan Baku Produk Makanan</h4>
                        </div>
                            <div class="card-body px-2">
                                <div class="table-responsive datatable-minimal">
                                    <table class="table custom-datatable">
                                        <thead>
                                            <tr>
                                            <th class="text-nowrap" style="min-width: 7rem;">Item ID</th>
                                            <th class="text-nowrap" style="min-width: 25rem;">Nama Bahan</th>
                                            <th class="text-nowrap">Jumlah Stok</th>
                                            <th class="text-nowrap">Nilai Bahan</th>
                                            <th class="text-nowrap">Status </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">SC-001</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Beras Sumo+ Premium</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">20 (kilogram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 400,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">SC-002</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Beras Puregreen Biasa</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">20 (kilogram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 250,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">FD-001</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Telur Omega+</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">40 (butir)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 120,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">FD-002</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Sayuran Topping (Tomat, Timun, Wortel)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">-</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">-</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">FD-003</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Sayuran Hijau (Sawi, Seledri, Bayam, Dll.)
                                                    </p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">-</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">-</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-success">Active</span>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-warning">Critical</span>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="col-2">
                                                    <div class="d-flex align-items-center">
                                                        <p class="font-bold mb-0">Z-000</p>
                                                    </div>
                                                </td>
                                                <td class="col-6">
                                                    <p class=" mb-0">Lorem Ipsum Dolor Sit Amet</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">1000 (gram)</p>
                                                </td>
                                                <td class="col-auto">
                                                    <p class=" mb-0">Rp 150,000</p>
                                                </td>
                                                <td class="col-auto">
                                                    
                                                    <span class="badge bg-danger">Inactive</span>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Right/Side -->
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body py-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl">
                            <img src="./assets/compiled/jpg/1.jpg" alt="Face 1">
                        </div>
                        <div class="ms-3 name">
                            <h5 class="font-bold">Faruq Zam-Zam</h5>
                            <h6 class="text-muted mb-0">@cursedwk</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Critical Stocks & Add Stocks</h4>
                </div>
                <div class="card-content pb-4">
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="name ms-4">
                            <h6 class="mb-1">Lorem Ipsum Dolor Sit</h6>
                            <h6 class="text-danger mb-0">2 Products Left</h6>
                        </div>
                    </div>
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="name ms-4">
                            <h6 class="mb-1">Lorem Ipsum Dolor Sit</h6>
                            <h6 class="text-danger mb-0">1 Products Left</h6>
                        </div>
                    </div>
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="name ms-4">
                            <h6 class="mb-1">Lorem Ipsum Dolor Sit</h6>
                            <h6 class="text-danger mb-0">2 Products Left</h6>
                        </div>
                    </div>
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="name ms-4">
                            <h6 class="mb-1">Lorem Ipsum Dolor Sit</h6>
                            <h6 class="text-danger mb-0">1 Products Left</h6>
                        </div>
                    </div>
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="name ms-4">
                            <h6 class="mb-1">Lorem Ipsum Dolor Sit</h6>
                            <h6 class="text-danger mb-0">2 Products Left</h6>
                        </div>
                    </div>
                    <div class="px-4">
                        <button type="button"
                            class="btn btn-block btn-xl btn-outline-primary font-bold mt-3"
                            data-bs-toggle="modal" data-bs-target="#border-less">Add
                            Stocks</button>
                    </div>
                    <!-- Add Stocks Modal -->
                    <div class="modal fade text-left modal-borderless" id="border-less" tabindex="-1"
                        role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Border-Less</h5>
                                    <button type="button" class="close rounded-pill" data-bs-dismiss="modal"
                                        aria-label="Close">
                                        <i data-feather="x"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>
                                        Bonbon caramels muffin. Chocolate bar oat cake cookie pastry dragée
                                        pastry. Carrot cake
                                        chocolate tootsie roll chocolate bar candy canes biscuit.
                                        Gummies bonbon apple pie fruitcake icing biscuit apple pie jelly-o
                                        sweet
                                        roll. Toffee sugar
                                        plum sugar plum jelly-o jujubes bonbon dessert carrot cake. Cookie
                                        dessert tart muffin topping
                                        donut icing fruitcake. Sweet roll cotton candy dragée danish Candy
                                        canes
                                        chocolate bar cookie.
                                        Gingerbread apple pie oat cake. Carrot cake fruitcake bear claw.
                                        Pastry
                                        gummi bears
                                        marshmallow jelly-o.
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light-primary"
                                        data-bs-dismiss="modal">Close
                                    </button>
                                    <button type="button" class="btn btn-primary ms-1"
                                        data-bs-dismiss="modal">Accept
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php

    $content = ob_get_clean();

include 'layouts/main.php';