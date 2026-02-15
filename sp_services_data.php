<?php
// sp_services_data.php - Services Data for Super Prompt Technical Services LLC

function getServicesData() {
    return [
        [
            "id" => 1,
            "name" => "HV/LV Electrification Work",
            "shortName" => "Electrification",
            "category" => "Electrical",
            "description" => "Installation, testing and commissioning of power and distribution transformers, Ring main units, metering panels, Feeder Pillars, MDB, SMDB etc.",
            "fullDescription" => "We provide comprehensive high voltage (HV) and low voltage (LV) electrification services including professional installation, rigorous testing, and complete commissioning of electrical infrastructure. Our experienced team ensures all installations meet DEWA and UAE electrical standards.",
            "features" => [
                "Power & Distribution Transformers Installation",
                "Ring Main Units (RMU) Setup",
                "Metering Panels Configuration",
                "Feeder Pillars Installation",
                "Main Distribution Board (MDB)",
                "Sub Main Distribution Board (SMDB)"
            ],
            "benefits" => [
                "DEWA Approved Installation",
                "Safety Compliant",
                "Expert Technicians",
                "24/7 Support Available"
            ],
            "image" => "https://images.unsplash.com/photo-1621905251918-48416bd8575a?w=800&auto=format&fit=crop",
            "icon" => "⚡"
        ],
        [
            "id" => 2,
            "name" => "HV/LV Cable Installation",
            "shortName" => "Cable Installation",
            "category" => "Electrical",
            "description" => "HV & LV underground cabling and installation of cables on trays/ladders as per standard & specification of local authority. Complete service from manual/machinery excavation, cable laying, back filling as per standard and reinstatement.",
            "fullDescription" => "Professional cable installation services for both high voltage and low voltage systems. We handle everything from excavation to final reinstatement, ensuring compliance with all local authority regulations and DEWA specifications.",
            "features" => [
                "Underground HV & LV Cabling",
                "Cable Tray & Ladder Installation",
                "Manual & Machinery Excavation",
                "Professional Cable Laying",
                "Standard Back Filling",
                "Complete Reinstatement Services"
            ],
            "benefits" => [
                "Local Authority Approved",
                "Minimal Site Disruption",
                "Quality Materials Used",
                "Timely Project Completion"
            ],
            "image" => "https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?w=800&auto=format&fit=crop",
            "icon" => "🔌"
        ],
        [
            "id" => 3,
            "name" => "Cable Jointing and Termination",
            "shortName" => "Cable Jointing",
            "category" => "Electrical",
            "description" => "Experienced and certified by local Authority (DEWA) cable jointers to carry out jointing and terminations of variety cable types and sizes HV up to 33KV and LV up to all size of single to four cores.",
            "fullDescription" => "Our DEWA-certified cable jointers have extensive experience in handling complex cable jointing and termination work. We work with all cable types and sizes, ensuring reliable and safe electrical connections.",
            "features" => [
                "DEWA Certified Cable Jointers",
                "HV Jointing up to 33KV",
                "LV Terminations (All Sizes)",
                "Single to Four Core Cables",
                "Professional Quality Assurance",
                "Emergency Jointing Services"
            ],
            "benefits" => [
                "Certified Professionals",
                "Zero Downtime Guarantee",
                "Quality Workmanship",
                "Long-lasting Solutions"
            ],
            "image" => "https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800&auto=format&fit=crop",
            "icon" => "🔗"
        ],
        [
            "id" => 4,
            "name" => "Earthing System",
            "shortName" => "Earthing",
            "category" => "Electrical",
            "description" => "Supply and installation of earthing system as per requirement of local authority.",
            "fullDescription" => "Complete earthing system solutions designed and installed according to UAE regulations and DEWA requirements. We ensure your electrical installations are properly grounded for maximum safety and protection.",
            "features" => [
                "Complete Earthing System Design",
                "Local Authority Compliant",
                "Professional Installation",
                "Quality Earthing Materials",
                "Safety Standards Met",
                "Testing & Certification"
            ],
            "benefits" => [
                "Enhanced Safety",
                "Lightning Protection",
                "Equipment Protection",
                "Regulatory Compliance"
            ],
            "image" => "https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=800&auto=format&fit=crop",
            "icon" => "🌍"
        ],
        [
            "id" => 5,
            "name" => "Air Conditioning, Ventilation & Air Filtering",
            "shortName" => "HVAC Services",
            "category" => "Mechanical",
            "description" => "Installation, maintenance and repairing of package and single AC units. Fabrication and Installation of all type Ducts with Insulations, Slot Grill, Damper, Canvas, Fire Damper, VCD fixing etc.",
            "fullDescription" => "Comprehensive HVAC solutions including installation, maintenance, and repair of all types of air conditioning systems. Our services cover complete duct fabrication, installation with proper insulation, and all necessary accessories.",
            "features" => [
                "AC Installation & Maintenance",
                "Package & Single Unit Repairs",
                "Complete Duct Fabrication",
                "Duct Insulation Services",
                "Slot Grill Installation",
                "Damper & Fire Damper Fixing",
                "VCD (Volume Control Damper) Installation",
                "Canvas Connections"
            ],
            "benefits" => [
                "Energy Efficient Solutions",
                "Improved Air Quality",
                "Regular Maintenance Plans",
                "24/7 Emergency Repairs"
            ],
            "image" => "https://images.unsplash.com/photo-1631545806609-c2f4f0e7a08e?w=800&auto=format&fit=crop",
            "icon" => "❄️"
        ],
        [
            "id" => 6,
            "name" => "Civil Works",
            "shortName" => "Civil Works",
            "category" => "Civil",
            "description" => "Excavation, Back filling and reinstatements of tiles or grass for telecom and water pipe laying, Road tiles fixing, casting of concrete foundation for feeder pillars/MDBs and sub stations.",
            "fullDescription" => "Complete civil works services supporting electrical and mechanical installations. We handle all aspects of excavation, construction, and restoration work with attention to detail and quality finish.",
            "features" => [
                "Professional Excavation Services",
                "Expert Back Filling",
                "Tile Reinstatement",
                "Grass Reinstatement",
                "Telecom Pipe Laying",
                "Water Pipe Laying",
                "Road Tile Fixing",
                "Concrete Foundation Casting",
                "Feeder Pillar Foundations",
                "MDB & Substation Foundations"
            ],
            "benefits" => [
                "Minimal Site Disruption",
                "Quality Restoration",
                "Experienced Team",
                "Fast Turnaround Time"
            ],
            "image" => "https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=800&auto=format&fit=crop",
            "icon" => "🏗️"
        ]
    ];
}

// Get service by ID
function getServiceById($id) {
    $services = getServicesData();
    foreach ($services as $service) {
        if ($service['id'] == $id) {
            return $service;
        }
    }
    return null;
}

// Get services by category
function getServicesByCategory($category) {
    $services = getServicesData();
    return array_filter($services, function($service) use ($category) {
        return strtolower($service['category']) === strtolower($category);
    });
}

// Get all service names for dropdown
function getServiceNames() {
    $services = getServicesData();
    return array_map(function($service) {
        return [
            'id' => $service['id'],
            'name' => $service['name'],
            'shortName' => $service['shortName']
        ];
    }, $services);
}
?>
