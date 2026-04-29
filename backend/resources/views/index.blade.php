<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>pruebas</h1>

   <button onclick="getTickets()"   >
        Get Tickets
   </button>
   
@foreach ($Tickets as $ticket)
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <h3>{{ $ticket['title'] }}</h3>
        <p>{{ $ticket['description'] }}</p>
        <strong>Status: {{ $ticket['status'] }}</strong>
    </div>
@endforeach


   </div>

    <script>
        function getTickets() {
            
            fetch('/getTickets')
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }
    </script>
</body>
</html>