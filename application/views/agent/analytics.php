<div class="content-wrapper">
<section class="content">
  <div class="row">
      
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Views</h3>
        </div>
        <div class="box-body">
            <canvas id="analyticsChart" style="width: 100%; height: 400px;"></canvas>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">City</h3>
        </div>
        <div class="box-body">
            <div id="city_chart" style="width: 100%; height: 400px;"></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Device</h3>
        </div>
        <div class="box-body">
            <div id="device_chart" style="width: 100%; height: 400px;"></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-xs-6">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title">Browser</h3>
        </div>
        <div class="box-body">
            <div id="browser_chart" style="width: 100%; height: 400px;"></div>
        </div>
      </div>
    </div>
    
  </div>
</section>
<br><br>
</div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        $("#Analytics").addClass('active');

        var ctx = document.getElementById('analyticsChart').getContext('2d');

        $.ajax({
            url: "<?= base_url('agent/get_analytics_data'); ?>",
            method: "GET",
            dataType: "json",
            success: function(response) {
                var labels = response.map(item => item.date);
                var data = response.map(item => item.total_hits);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Views',
                            data: data,
                            borderColor: 'blue',
                            backgroundColor: 'rgba(0, 0, 255, 0.2)',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { title: { display: true, text: 'Date' } },
                            y: { title: { display: true, text: 'Total Views' }, beginAtZero: true }
                        }
                    }
                });
            }
        });
    });
</script>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load("current", {packages:["corechart"]});
    google.charts.setOnLoadCallback(drawCharts);

    function drawCharts() {
    // Colors for charts
    var colorsArray = [
        '#4285F4', '#EA4335', '#FBBC05', '#34A853', '#FF5733', '#33FFBD', 
        '#FFC300', '#8E44AD', '#2C3E50', '#E67E22', '#1ABC9C', '#C0392B'
    ];

    // Fetch city data dynamically
    fetch("<?= base_url('agent/get_city_data'); ?>")
        .then(response => response.json())
        .then(data => {
            var cityData = [['City', 'Count']];
            data.forEach(item => {
                cityData.push([item.location, parseInt(item.total)]);
            });

            var dataTable = google.visualization.arrayToDataTable(cityData);
            var options = {
                title: 'City',
                pieHole: 0.4,
                colors: colorsArray
            };
            var chart = new google.visualization.PieChart(document.getElementById('city_chart'));
            chart.draw(dataTable, options);
        });

    // Fetch device data dynamically
    fetch("<?= base_url('agent/get_device_data'); ?>")
        .then(response => response.json())
        .then(data => {
            var deviceData = [['Device', 'Count']];
            data.forEach(item => {
                deviceData.push([item.device, parseInt(item.total)]);
            });

            var dataTable = google.visualization.arrayToDataTable(deviceData);
            var options = {
                title: 'Device',
                pieHole: 0.4,
                colors: colorsArray
            };
            var chart = new google.visualization.PieChart(document.getElementById('device_chart'));
            chart.draw(dataTable, options);
        });

    // Fetch browser data dynamically
    fetch("<?= base_url('agent/get_browser_data'); ?>")
        .then(response => response.json())
        .then(data => {
            var browserData = [['Browser', 'Count']];
            data.forEach(item => {
                browserData.push([item.browser, parseInt(item.total)]);
            });

            var dataTable = google.visualization.arrayToDataTable(browserData);
            var options = {
                title: 'Browser',
                pieHole: 0.4,
                colors: colorsArray
            };
            var chart = new google.visualization.PieChart(document.getElementById('browser_chart'));
            chart.draw(dataTable, options);
        });
}


</script>