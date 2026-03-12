

    <?php
          foreach($message->result() as $row){
    ?>
          <div id="msg">
            <?php echo $row->name."<br>";?>
          </div>
    <?php

          }
    ?>


	<script src="https://cdn.socket.io/4.7.4/socket.io.min.js"></script>
	<script>


  var socket = io.connect( 'http://'+window.location.hostname+':3000' );

  socket.on( 'new_message2', function( data ) {
      $( "#msg" ).prepend(data.text+"<br>");
  });

</script>
