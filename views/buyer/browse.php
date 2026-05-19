<h2>Browse Auctions</h2>

<input type="text"
       id="search"
       placeholder="Search">

<button onclick="loadData()">
    Search
</button>

<div id="result"></div>

<br><br>

<a href="dashboard.php">
    Back to Dashboard
</a>

<script>

function loadData(){

    var keyword =
    document.getElementById("search").value;

    var xhttp =
    new XMLHttpRequest();

    xhttp.onreadystatechange = function(){

        if(this.readyState == 4 &&
           this.status == 200){

            document.getElementById("result").innerHTML =
            this.responseText;

        }

    };

    xhttp.open(
        "GET",
        "../../api/search_auctions.php?keyword=" + keyword,
        true
    );

    xhttp.send();

}

loadData();

</script>