<?php 
include 'admin/db_connect.php'; 
?>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 20px;
    }

    /* Header Styles */
    .header {
        background-color: #007bff;
        color: white;
        padding: 20px;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .header h1 {
        margin: 0;
        font-size: 2rem;
        font-weight: bold;
    }

    .header p {
        margin: 5px 0 0;
        font-size: 1rem;
        opacity: 0.8;
    }

    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .card-header {
        background-color: #007bff;
        color: white;
        font-weight: bold;
        padding: 15px;
        border-bottom: none;
        text-align: center;
        border-radius: 10px 10px 0 0;
    }

    .card-body {
        padding: 20px;
    }

    #cat-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
        padding: 0;
    }

    #cat-list li {
        cursor: pointer;
        padding: 10px 15px;
        background-color: #ffffff;
        border: 1px solid #ddd;
        margin-bottom: 5px;
        border-radius: 5px;
        transition: background-color 0.3s ease, color 0.3s ease;
        width: 48%;
        text-align: center;
        margin-bottom: 10px;
    }

    #cat-list li:hover {
        color: white;
        background-color: #007bff;
    }

    #cat-list li.active {
        background-color: #007bff;
        color: white;
    }

    .prod-item p {
        margin: unset;
        color: #333;
    }

    .prod-item .truncate {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .bid-tag {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .badge {
        font-size: 0.9rem;
        padding: 10px;
        border-radius: 50px;
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .card-img-top {
        height: 150px;
        object-fit: cover;
    }

    .col-sm-4 {
        flex: 0 0 30%;
        max-width: 30%;
        padding: 5px;
    }
</style>

<?php 
$cid = isset($_GET['category_id']) ? $_GET['category_id'] : 0;
?>
<div class="header">
    <h1>Welcome to Our Auction Site</h1>
    <p>Find your next great deal today!</p>
</div>
<div class="contain-fluid">
    <div class="col-lg-12">
        <div class="row">
            <div class="col-md-9 order-md-2">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <?php
                                $where = "";
                                if($cid > 0){
                                    $where  = " and category_id =$cid ";
                                }
                                $cat = $conn->query("SELECT * FROM products where unix_timestamp(bid_end_datetime) >= ".strtotime(date("Y-m-d H:i"))." $where order by name asc");
                                if($cat->num_rows <= 0){
                                    echo "<center><h4><i>No Available Product.</i></h4></center>";
                                } 
                                while($row=$cat->fetch_assoc()):
                             ?>
                             <div class="col-sm-4">
                                 <div class="card">
                                    <div class="float-right align-top bid-tag">
                                         <span class="badge badge-pill badge-primary text-white"><i class="fa fa-tag"></i> <?php echo number_format($row['start_bid']) ?></span>
                                     </div>
                                     <img class="card-img-top" src="admin/assets/uploads/<?php echo $row['img_fname'] ?>" alt="Card image cap">
                                      <div class="float-right align-top d-flex">
                                         <span class="badge badge-pill badge-warning text-white"><i class="fa fa-hourglass-half"></i> <?php echo date("M d,Y h:i A",strtotime($row['bid_end_datetime'])) ?></span>
                                     </div>
                                     <div class="card-body prod-item">
                                         <p class="font-weight-bold"><?php echo $row['name'] ?></p>
                                         <p><small><?php echo $cat_arr[$row['category_id']] ?></small></p>
                                         <p class="truncate"><?php echo $row['description'] ?></p>
                                        <button class="btn btn-primary btn-sm view_prod" type="button" data-id="<?php echo $row['id'] ?>"> View</button>
                                     </div>
                                 </div>
                             </div>
                            <?php endwhile; ?>
                            </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 order-md-1">
                <div class="card">
                    <div class="card-header">Categories</div>
                    <div class="card-body">
                        <ul class='list-group' id='cat-list'>
                            <li class='list-group-item' data-id='all' data-href="index.php?page=home&category_id=all">All</li>
                            <?php
                                $cat = $conn->query("SELECT * FROM categories order by name asc");
                                while($row=$cat->fetch_assoc()):
                                    $cat_arr[$row['id']] = $row['name'];
                             ?>
                            <li class='list-group-item' data-id='<?php echo $row['id'] ?>' data-href="index.php?page=home&category_id=<?php echo $row['id'] ?>"><?php echo ucwords($row['name']) ?></li>

                            <?php endwhile; ?>
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#cat-list li').click(function(){
        location.href = $(this).attr('data-href')
    })
     $('#cat-list li').each(function(){
        var id = '<?php echo $cid > 0 ? $cid : 'all' ?>';
        if(id == $(this).attr('data-id')){
            $(this).addClass('active')
        }
    })
     $('.view_prod').click(function(){
        uni_modal_right('View Product','view_prod.php?id='+$(this).attr('data-id'))
     })
</script>
