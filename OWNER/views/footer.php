
<?php

$ownerProperties = json_encode($properties);
$ownerAppointments = json_encode($appointmentList);
$ownerMessage = json_encode($message);

?>

        </div>
    </div>

    <script>
        var ownerProperties = <?php echo $ownerProperties; ?>;
        var ownerAppointments = <?php echo $ownerAppointments; ?>;
        var ownerMessage = <?php echo $ownerMessage; ?>;
    </script>

    <script src="owner.js"></script>

</body>
</html>
