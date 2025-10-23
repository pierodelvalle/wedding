<template>
  <div class="w-full h-full grid md:grid-cols-[25%_1fr] md:gap-8 px-4 py-8 md:p-16 bg-goldenrod">
    <div class="
      -mt-12 md:mt-0
      relative min-h-80 order-last md:order-[initial]
      text-center md:text-left flex flex-col-reverse md:flex-col items-center md:items-baseline gap-8">
      <div>
        <p class="font-kansas italic font-bold text-3xl z-10 relative text-st">{{ $t(`venue.heading`) }}</p>
        <p class="text-lg leading-tight">{{ $t(`venue.description`) }}</p>
      </div>
      <img 
        :src="concordiaImage2" 
        class="
          select-none shadow-lg 
          border-8 border-white 
          -rotate-5
          w-80 sm:min-w-100 xl:min-w-120
          relative z-20 left-0"/>
      <div class="
        md:absolute z-20 md:top-1/2 md:translate-y-[-50%] md:-left-6">
      </div>
    </div>
    <div>
      <div ref="mapContainer" class="w-full h-full min-h-[75vh] rounded-xl"></div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Loader } from '@googlemaps/js-api-loader'
import concordiaImage2 from '@/assets/img/concordia.webp'

const mapContainer = ref(null)

const colors = {
  background: '#FFF6ED',
  medium: '#f4afc0',
  accent: '#dc8f83',
}

// Custom map style matching your wedding colors
const weddingMapStyle = [
  {
    "featureType": "all",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.background }
    ]
  },
  {
    "featureType": "all",
    "elementType": "geometry.fill",
    "stylers": [
      { "color": colors.background }
    ]
  },
  {
    "featureType": "water",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.medium },
      { "lightness": 20 }
    ]
  },
  {
    "featureType": "landscape",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.background } // Landscape
    ]
  },
  {
    "featureType": "road",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.medium },
      { "lightness": 40 }
    ]
  },
  {
    "featureType": "road.highway",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.accent },
      { "lightness": 10 }
    ]
  },
  {
    "featureType": "road.arterial",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.accent },
      { "lightness": 50 }
    ]
  },
  {
    "featureType": "road.local",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.medium },
      { "lightness": 60 }
    ]
  },
  {
    "featureType": "poi",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.medium },
      { "lightness": 60 }
    ]
  },
  {
    "featureType": "poi.park",
    "elementType": "geometry",
    "stylers": [
      { "color": "#F3BD69" },
      { "lightness": 80 }
    ]
  },
  {
    "featureType": "transit",
    "elementType": "geometry",
    "stylers": [
      { "color": colors.accent },
      { "lightness": 40 }
    ]
  },
  {
    "featureType": "administrative",
    "elementType": "geometry.stroke",
    "stylers": [
      { "color": "#d34d52" },
      { "lightness": 40 },
      { "weight": 1 }
    ]
  },
  {
    "featureType": "poi.business",
    "elementType": "all",
    "stylers": [
      { "visibility": "off" }
    ]
  },
  {
    "featureType": "poi.medical",
    "elementType": "geometry", 
    "stylers": [
      { "color": colors.medium },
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
    "featureType": "all",
    "elementType": "labels.text.fill",
    "stylers": [
      { "color": "#000" }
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
      zoom: 13,
      center: concordiaClub,
      styles: weddingMapStyle,
      mapTypeControl: false,
      streetViewControl: false,
      fullscreenControl: false,
      minZoom: 5,
      maxZoom: 20,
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
