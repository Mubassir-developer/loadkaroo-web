<?php
$InquiryFormMeta = [
    'shipmentType' => [
        'DTD' => 'Door to door',
        'import' => 'Import',
        'export' => 'Export',
        'shifting' => 'Home Shifting',
    ],
    'vehicleType' => [
        'Any' => 'Any',
        'Suzuki_Close' => 'Suzuki (Close)',
        'Shehzore_Close' => 'Shehzore (Close)',
        'Mazda_12_14Ft_Close' => 'Mazda 12 - 14Ft (Close)',
        'Mazda_16Ft_Close' => 'Mazda 16Ft (Close)',
        'Mazda_16Ft_Close' => 'Mazda 16Ft (Close)',
        'Mazda_17Ft_Close' => 'Mazda 17Ft (Close)',
        'Mazda_18Ft_Close' => 'Mazda 18Ft (Close)',
        'Mazda_20Ft_Close' => 'Mazda 20Ft (Close)',
        'HTV_20ft_Container' => 'HTV 20ft Container',
        'HTV_40ft_Container' => 'HTV 40ft Container',
        'HTV_45ft_Container' => 'HTV 45ft Container',
        'HTV_50ft_Container' => 'HTV 50ft Container',
        'Reefer_20ft_Container' => 'Reefer 20ft Container',
        'Reefer_40ft_Container' => 'Reefer 40ft Container',
        'Recovery_truck' => 'Recovery truck',
        '20ft_Flatbed' => '20ft Flatbed',
        '40ft_Flatbed' => '40ft Flatbed',
        '43ft_Flatbed' => '43ft Flatbed',
    ],
];
?>
<form class="form auto-hitter" method="POST" action="<?= baseUrl('submit') ?>/" style="margin-top:13px">
    <input type="hidden" name="form_name" value="inquiry_form">
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <input type="text" name="name" placeholder="Name *" required="">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <input type="text" name="phone" placeholder="Phone *" required="">
            </div>
        </div>
        <?php /*
        <div class="col-lg-6">
            <div class="form-group">
                <input type="text" name="phone" placeholder="Company Name">
            </div>
        </div> 
        */ ?>
    </div>
    <h2>Shipment Details</h2>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <select name="shipment_type" required>
                    <?= createSelectOptions($InquiryFormMeta['shipmentType'], 'Shipment Type') ?>
                </select>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <input type="number" name="weight" placeholder="Cargo Weight (tons) *" step="0.1" min="0.1" required="">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <select name="vehicle_type" required>
                    <?= createSelectOptions($InquiryFormMeta['vehicleType'], 'Vehicle Type') ?>
                </select>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <input type="number" step="1" min="1" max="20" name="no_of_vehicle" placeholder="Number of vehicle *" >
            </div>
        </div>
    </div>
    <h2>Address Details</h2>
    <div class="row">
        <div class="col-lg-12">
            <div class="form-group">
                <input type="text" name="address_pick_up" placeholder="Pickup Address *" required="">
            </div>
        </div>
        <div class="col-lg-12">
            <div class="form-group">
                <input type="text" name="address_dropof_up" placeholder="Drop off Address *" required="">
            </div>
        </div>
        <div class="col-lg-12 dis-none empty_pickup">
            <div class="form-group">
                <input type="text" name="empty_pickup" placeholder="Empty Pickup *">
            </div>
        </div>
        <div class="col-lg-12 dis-none empty_dropoff">
            <div class="form-group">
                <input type="text" name="empty_dropoff" placeholder="Empty Drop off *">
            </div>
        </div>
        <div class="col-12">
            <div class="form-group login-btn">
                <button class="btn" type="submit">Submit Inquiry</button>
            </div>
        </div>
    </div>
</form>