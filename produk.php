<?php

$title = 'Dashboard';

ob_start();
?>

<div class="page-heading">
    <h4>Produk - Pengelolaan Produk Usaha</h4>
</div>
<div class="page-content">
    <section class="row">
        <!-- Center/Main -->
        <div class="col-12 col-lg-9">
            <!-- <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div
                                    class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon blue mb-2">
                                        <i class="iconly-boldBuy"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Active Products</h6>
                                    <h6 class="font-extrabold mb-0">230 Products</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div
                                    class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon red mb-2">
                                        <i class="iconly-boldDocument"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Critical Stocks</h6>
                                    <h6 class="font-extrabold mb-0">5 Ingredients</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div
                                    class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldChart"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Today's Sales</h6>
                                    <h6 class="font-extrabold mb-0">50 Products</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div
                                    class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon purple mb-2">
                                        <i class="iconly-boldWallet"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Cash Inflow</h6>
                                    <h6 class="font-extrabold mb-0">Rp 950,000</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="row">
                <!-- Product Lists -->
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-content">
                            <img class="card-img-top img-fluid" src="./assets/compiled/jpg/bg-pexels1.jpg"
                                alt="Card image cap" style="height: 10rem" />
                            <div class="card-body">
                                <h5 class="card-title">Product Examples</h5>
                                <p class="card-text">
                                    Cupcake fruitcake macaroon donut pastry gummies tiramisu chocolate bar
                                    muffin.
                                </p>
                                <button type="button" class="btn btn-block btn-primary block font-bold mt-3"
                                    data-bs-toggle="modal" data-bs-target="#border-less1">Edit
                                    Product</button>
                            </div>
                            <!-- Edit Product Modal -->
                            <div class="modal fade text-left modal-borderless" id="border-less1"
                                tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Product 1</h5>
                                            <button type="button" class="close rounded-pill"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <i data-feather="x"></i>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>
                                                Bonbon caramels muffin. Chocolate bar oat cake cookie pastry
                                                dragée
                                                pastry. Carrot cake
                                                chocolate tootsie roll chocolate bar candy canes biscuit.
                                                Gummies bonbon apple pie fruitcake icing biscuit apple pie
                                                jelly-o
                                                sweet
                                                roll. Toffee sugar
                                                plum sugar plum jelly-o jujubes bonbon dessert carrot cake.
                                                Cookie
                                                dessert tart muffin topping
                                                donut icing fruitcake. Sweet roll cotton candy dragée danish
                                                Candy
                                                canes
                                                chocolate bar cookie.
                                                Gingerbread apple pie oat cake. Carrot cake fruitcake bear
                                                claw.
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
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-content">
                            <img class="card-img-top img-fluid" src="./assets/compiled/jpg/bg-pexels2.jpg"
                                alt="Card image cap" style="height: 10rem" />
                            <div class="card-body">
                                <h5 class="card-title">Product Examples</h5>
                                <p class="card-text">
                                    Cupcake fruitcake macaroon donut pastry gummies tiramisu chocolate bar
                                    muffin.
                                </p>
                                <button type="button" class="btn btn-block btn-primary block font-bold mt-3"
                                    data-bs-toggle="modal" data-bs-target="#border-less2">Edit
                                    Product</button>
                            </div>
                            <!-- Edit Product Modal -->
                            <div class="modal fade text-left modal-borderless" id="border-less2"
                                tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Product 2</h5>
                                            <button type="button" class="close rounded-pill"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <i data-feather="x"></i>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>
                                                Bonbon caramels muffin. Chocolate bar oat cake cookie pastry
                                                dragée
                                                pastry. Carrot cake
                                                chocolate tootsie roll chocolate bar candy canes biscuit.
                                                Gummies bonbon apple pie fruitcake icing biscuit apple pie
                                                jelly-o
                                                sweet
                                                roll. Toffee sugar
                                                plum sugar plum jelly-o jujubes bonbon dessert carrot cake.
                                                Cookie
                                                dessert tart muffin topping
                                                donut icing fruitcake. Sweet roll cotton candy dragée danish
                                                Candy
                                                canes
                                                chocolate bar cookie.
                                                Gingerbread apple pie oat cake. Carrot cake fruitcake bear
                                                claw.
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
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-content">
                            <img class="card-img-top img-fluid" src="./assets/compiled/jpg/bg-pexels3.jpg"
                                alt="Card image cap" style="height: 10rem" />
                            <div class="card-body">
                                <h5 class="card-title">Product Examples</h5>
                                <p class="card-text">
                                    Cupcake fruitcake macaroon donut pastry gummies tiramisu chocolate bar
                                    muffin.
                                </p>
                                <button type="button" class="btn btn-block btn-primary block font-bold mt-3"
                                    data-bs-toggle="modal" data-bs-target="#border-less3">Edit
                                    Product</button>
                            </div>
                            <!-- Edit Product Modal -->
                            <div class="modal fade text-left modal-borderless" id="border-less3"
                                tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Product 3</h5>
                                            <button type="button" class="close rounded-pill"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <i data-feather="x"></i>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>
                                                Bonbon caramels muffin. Chocolate bar oat cake cookie pastry
                                                dragée
                                                pastry. Carrot cake
                                                chocolate tootsie roll chocolate bar candy canes biscuit.
                                                Gummies bonbon apple pie fruitcake icing biscuit apple pie
                                                jelly-o
                                                sweet
                                                roll. Toffee sugar
                                                plum sugar plum jelly-o jujubes bonbon dessert carrot cake.
                                                Cookie
                                                dessert tart muffin topping
                                                donut icing fruitcake. Sweet roll cotton candy dragée danish
                                                Candy
                                                canes
                                                chocolate bar cookie.
                                                Gingerbread apple pie oat cake. Carrot cake fruitcake bear
                                                claw.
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
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-content">
                            <img class="card-img-top img-fluid" src="./assets/compiled/jpg/bg-pexels4.jpg"
                                alt="Card image cap" style="height: 10rem" />
                            <div class="card-body">
                                <h5 class="card-title">Product Examples</h5>
                                <p class="card-text">
                                    Cupcake fruitcake macaroon donut pastry gummies tiramisu chocolate bar
                                    muffin.
                                </p>
                                <button type="button" class="btn btn-block btn-primary block font-bold mt-3"
                                    data-bs-toggle="modal" data-bs-target="#border-less4">Edit
                                    Product</button>
                            </div>
                            <!-- Edit Product Modal -->
                            <div class="modal fade text-left modal-borderless" id="border-less4"
                                tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Product 4</h5>
                                            <button type="button" class="close rounded-pill"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <i data-feather="x"></i>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>
                                                Bonbon caramels muffin. Chocolate bar oat cake cookie pastry
                                                dragée
                                                pastry. Carrot cake
                                                chocolate tootsie roll chocolate bar candy canes biscuit.
                                                Gummies bonbon apple pie fruitcake icing biscuit apple pie
                                                jelly-o
                                                sweet
                                                roll. Toffee sugar
                                                plum sugar plum jelly-o jujubes bonbon dessert carrot cake.
                                                Cookie
                                                dessert tart muffin topping
                                                donut icing fruitcake. Sweet roll cotton candy dragée danish
                                                Candy
                                                canes
                                                chocolate bar cookie.
                                                Gingerbread apple pie oat cake. Carrot cake fruitcake bear
                                                claw.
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
                <div class="card-content pb-4">
                    <div class="px-4 mt-2">
                        <button type="button"
                            class="btn btn-block btn-xl btn-outline-primary font-bold mt-3"
                            data-bs-toggle="modal" data-bs-target="#border-less">Create New Product</button>
                    </div>
                    <!-- Employees Shift Modal -->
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
            <div class="card">
                <div class="card-header">
                    <h4>Product Sales by Category</h4>
                </div>
                <div class="card-body">
                    <div id="chart-visitors-profile"></div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php

$content = ob_get_clean();

include 'layouts/main.php';