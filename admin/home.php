<?php include 'db_connect.php' ?>
<style>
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

    .card-body {
        padding: 20px;
        position: relative;
    }

    span.float-right.summary_icon {
        font-size: 3rem;
        position: absolute;
        right: 1rem;
        color: #ffffff96;
    }

    .imgs {
        margin: .5em;
        max-width: calc(100%);
        max-height: calc(100%);
    }

    .imgs img {
        max-width: calc(100%);
        max-height: calc(100%);
        cursor: pointer;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }

    .imgs img:hover {
        transform: scale(1.05);
    }

    #imagesCarousel, #imagesCarousel .carousel-inner, #imagesCarousel .carousel-item {
        height: 60vh !important;
        background: black;
        border-radius: 10px;
        overflow: hidden;
    }

    #imagesCarousel .carousel-item.active,
    #imagesCarousel .carousel-item-next {
        display: flex !important;
    }

    #imagesCarousel .carousel-item img {
        margin: auto;
        border-radius: 10px;
    }

    #imagesCarousel img {
        width: auto !important;
        height: auto !important;
        max-height: calc(100%) !important;
        max-width: calc(100%) !important;
    }

    .containe-fluid {
        padding: 20px;
    }
</style>

<div class="header">
    <h1>Welcome Back!</h1>
    <p><?php echo "Hello, " . $_SESSION['login_name'] . "!"; ?></p>
</div>

<div class="containe-fluid">
    <div class="row mt-3 ml-3 mr-3">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h2>Dashboard</h2>
                    <hr>
                    <p>Welcome back, <?php echo $_SESSION['login_name']; ?>! Here’s what’s happening with your account.</p>
                </div>
            </div>      			
        </div>
    </div>
</div>

<script>
    $('#manage-records').submit(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url:'ajax.php?action=save_track',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success:function(resp){
                resp = JSON.parse(resp);
                if(resp.status == 1){
                    alert_toast("Data successfully saved", 'success');
                    setTimeout(function(){
                        location.reload();
                    }, 800);
                }
            }
        });
    });

    $('#tracking_id').on('keypress', function(e){
        if(e.which == 13){
            get_person();
        }
    });

    $('#check').on('click', function(e){
        get_person();
    });

    function get_person(){
        start_load();
        $.ajax({
            url: 'ajax.php?action=get_pdetails',
            method: "POST",
            data: { tracking_id: $('#tracking_id').val() },
            success: function(resp){
                if(resp){
                    resp = JSON.parse(resp);
                    if(resp.status == 1){
                        $('#name').html(resp.name);
                        $('#address').html(resp.address);
                        $('[name="person_id"]').val(resp.id);
                        $('#details').show();
                        end_load();
                    } else if(resp.status == 2){
                        alert_toast("Unknown tracking id.", 'danger');
                        end_load();
                    }
                }
            }
        });
    }
</script>
