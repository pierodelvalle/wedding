<template>
  <div ref="mapContainer" class="w-full h-full min-h-[400px]"></div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Loader } from '@googlemaps/js-api-loader'

const mapContainer = ref(null)

// Custom map style matching your wedding colors
const weddingMapStyle = [
  {
    "featureType": "all",
    "elementType": "geometry",
    "stylers": [
      { "color": "#fff0e0" } // Background
    ]
  },
  {
    "featureType": "all",
    "elementType": "geometry.fill",
    "stylers": [
      { "color": "#fff0e0" }
    ]
  },
  {
    "featureType": "water",
    "elementType": "geometry",
    "stylers": [
      { "color": "#E58A7E" }, // Water
      { "lightness": 20 }
    ]
  },
  {
    "featureType": "landscape",
    "elementType": "geometry",
    "stylers": [
      { "color": "#fff0e0" } // Landscape
    ]
  },
  {
    "featureType": "road",
    "elementType": "geometry",
    "stylers": [
      { "color": "#E58A7E" },
      { "lightness": 40 }
    ]
  },
  {
    "featureType": "road.highway",
    "elementType": "geometry",
    "stylers": [
      { "color": "#E06F92" }, // Highways
      { "lightness": 10 }
    ]
  },
  {
    "featureType": "road.arterial",
    "elementType": "geometry",
    "stylers": [
      { "color": "#E06F92" }, // Olive arterial roads
      { "lightness": 50 }
    ]
  },
  {
    "featureType": "road.local",
    "elementType": "geometry",
    "stylers": [
      { "color": "#E58A7E" },
      { "lightness": 60 }
    ]
  },
  {
    "featureType": "poi",
    "elementType": "geometry",
    "stylers": [
      { "color": "#E58A7E" }, // Points of interest
      { "lightness": 60 }
    ]
  },
  {
    "featureType": "poi.park",
    "elementType": "geometry",
    "stylers": [
      { "color": "#F3BD69" }, // Parks
      { "lightness": 80 }
    ]
  },
  {
    "featureType": "transit",
    "elementType": "geometry",
    "stylers": [
      { "color": "#E06F92" }, // Transit
      { "lightness": 40 }
    ]
  },
  {
    "featureType": "administrative",
    "elementType": "geometry.stroke",
    "stylers": [
      { "color": "#d34d52" }, // Borders
      { "lightness": 40 },
      { "weight": 1 }
    ]
  },
  {
    "featureType": "poi.business",
    "elementType": "geometry",
    "stylers": [
      { "color": "#F3BD69" },
      { "lightness": 40 }
    ]
  },
  {
    "featureType": "poi.medical",
    "elementType": "geometry", 
    "stylers": [
      { "color": "#E58A7E" },
      { "lightness": 50 }
    ]
  },
  {
    "featureType": "poi.school",
    "elementType": "geometry",
    "stylers": [
      { "color": "#F3BD69" },
      { "lightness": 60 }
    ]
  },
  {
    "featureType": "poi.government",
    "elementType": "geometry",
    "stylers": [
      { "color": "#E06F92" },
      { "lightness": 50 }
    ]
  },
  {
    "featureType": "all",
    "elementType": "labels.text.fill",
    "stylers": [
      { "color": "#000" } // Text
    ]
  },
  {
    "featureType": "all",
    "elementType": "labels.text.stroke",
    "stylers": [
      { "color": "#ffffff" },
      { "weight": 2 }
    ]
  }
]

onMounted(async () => {
  try {
    // Get API key from environment variable
    const apiKey = import.meta.env.VITE_GOOGLE_MAPS_API_KEY
    
    if (!apiKey) {
      throw new Error('Google Maps API key not found in environment variables')
    }

    const loader = new Loader({
      apiKey: apiKey,
      version: "weekly",
    })

    const { Map } = await loader.importLibrary("maps")
    const { Marker } = await loader.importLibrary("marker")

    // Concordia Club coordinates
    const concordiaClub = { 
      lat: 43.430659, 
      lng: -80.478705 
    }

    const map = new Map(mapContainer.value, {
      zoom: 15,
      center: concordiaClub,
      styles: weddingMapStyle,
      mapTypeControl: false,
      streetViewControl: false,
      fullscreenControl: false,
      minZoom: 12,  // Prevent zooming in too far
      maxZoom: 17,  // Prevent zooming out too far
    })

    // Custom marker for the venue
    new Marker({
      position: concordiaClub,
      map: map,
      title: "Concordia Club - Wedding Venue",
    })

  } catch (error) {
    console.error('Error loading Google Maps:', error)
    // Fallback to show address text if maps fail to load
    mapContainer.value.innerHTML = `
      <div class="flex items-center justify-center h-full bg-rose text-scarlet p-8 text-center">
        <div>
          <h3 class="text-xl font-semibold mb-2">Concordia Club</h3>
          <p>429 Ottawa St S</p>
          <p>Kitchener, Ontario</p>
          <p class="mt-2 text-sm">Map unavailable - please check your connection</p>
        </div>
      </div>
    `
  }
})
</script>
