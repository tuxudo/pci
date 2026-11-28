<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Pci_model::class, function (Faker\Generator $faker) {
    $devices = [
        [
            'name' => 'Apple Ethernet Controller',
            'device_id' => '0x1d6a',
            'device_type' => 'Ethernet Controller',
            'device_name' => 'Aquantia AQC107',
            'vendor_id' => '0x1d6a',
            'subsystem_id' => '0x0001',
            'subsystem_vendor_id' => '0x106b',
            'link_speed' => '8.0 GT/s',
            'link_width' => 'x4',
            'slot' => 'PCI Slot 1',
        ],
        [
            'name' => 'Intel Wi-Fi 6 AX201',
            'device_id' => '0x06f0',
            'device_type' => 'Network Controller',
            'device_name' => 'Wi-Fi 6 AX201',
            'vendor_id' => '0x8086',
            'subsystem_id' => '0x4070',
            'subsystem_vendor_id' => '0x8086',
            'link_speed' => '8.0 GT/s',
            'link_width' => 'x1',
            'slot' => 'PCI Slot 0',
        ],
        [
            'name' => 'Apple SSD Controller',
            'device_id' => '0x2001',
            'device_type' => 'Mass Storage Controller',
            'device_name' => 'Apple ANS2 NVMe Controller',
            'vendor_id' => '0x106b',
            'subsystem_id' => '0x0000',
            'subsystem_vendor_id' => '0x106b',
            'link_speed' => '16.0 GT/s',
            'link_width' => 'x4',
            'slot' => 'Built-in',
        ],
    ];
    $d = $faker->randomElement($devices);

    return [
        'name' => $d['name'],
        'device_id' => $d['device_id'],
        'device_type' => $d['device_type'],
        'driver_installed' => $faker->boolean(90) ? 'True' : 'False',
        'link_speed' => $d['link_speed'],
        'link_width' => $d['link_width'],
        'msi' => $faker->boolean(60) ? 'True' : 'False',
        'device_name' => $d['device_name'],
        'revision_id' => '0x' . $faker->regexify('[0-9a-f]{2}'),
        'slot_name' => $d['slot'],
        'subsystem_id' => $d['subsystem_id'],
        'subsystem_vendor_id' => $d['subsystem_vendor_id'],
        'vendor_id' => $d['vendor_id'],
    ];
});
