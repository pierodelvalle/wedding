<template>
  <img
    :src="src"
    :alt="alt"
    :style="imageStyle"
    class="absolute cursor-move select-none shadow-lg border-8 md:border-12 border-cream"
    @mousedown="startDrag"
    @touchstart="startDrag"
    @dragstart.prevent
    draggable="false"
  />
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

const props = defineProps({
  src: String,
  alt: {
    type: String,
    default: ''
  },
  initialX: {
    type: Number,
    default: 0
  },
  initialY: {
    type: Number,
    default: 0
  },
  width: {
    type: String,
    default: '36rem'
  }
})

const x = ref(props.initialX)
const y = ref(props.initialY)
const rotation = ref(0)
const dragging = ref(false)
const offset = ref({ x: 0, y: 0 })
let lastTime = 0
let lastPos = { x: 0, y: 0 }
let velocity = { x: 0, y: 0 }
let momentumFrame = null

const imageStyle = computed(() => ({
  left: x.value + 'px',
  top: y.value + 'px',
  width: props.width,
  zIndex: 10,
  position: 'absolute',
  transform: `rotate(${rotation.value}deg)`
}))

onMounted(() => {
  rotation.value = (Math.random() * 4) - (Math.random() * 8)
})

function startDrag(e) {
  dragging.value = true
  if (e.type === 'touchstart') {
    e.preventDefault()
  }
  const clientX = e.type === 'touchstart' ? e.touches[0].clientX : e.clientX
  const clientY = e.type === 'touchstart' ? e.touches[0].clientY : e.clientY
  offset.value = {
    x: clientX - x.value,
    y: clientY - y.value
  }
  lastTime = performance.now()
  lastPos = { x: clientX, y: clientY }
  velocity = { x: 0, y: 0 }
  if (momentumFrame) {
    cancelAnimationFrame(momentumFrame)
    momentumFrame = null
  }
  document.addEventListener('mousemove', onDrag)
  document.addEventListener('mouseup', stopDrag)
  document.addEventListener('touchmove', onDrag, { passive: false })
  document.addEventListener('touchend', stopDrag)
}

function onDrag(e) {
  if (!dragging.value) return
  if (e.type === 'mousemove' && e.buttons !== 1) return
  if (e.type === 'touchmove') {
    e.preventDefault()
  }
  const clientX = e.type === 'touchmove' ? e.touches[0].clientX : e.clientX
  const clientY = e.type === 'touchmove' ? e.touches[0].clientY : e.clientY
  x.value = clientX - offset.value.x
  y.value = clientY - offset.value.y
  // Calculate velocity
  const now = performance.now()
  const dt = now - lastTime
  if (dt > 0) {
    velocity.x = (clientX - lastPos.x) / dt * 16 // scale to 60fps
    velocity.y = (clientY - lastPos.y) / dt * 16
  }
  lastTime = now
  lastPos = { x: clientX, y: clientY }
}

function stopDrag() {
  dragging.value = false
  document.removeEventListener('mousemove', onDrag)
  document.removeEventListener('mouseup', stopDrag)
  document.removeEventListener('touchmove', onDrag)
  document.removeEventListener('touchend', stopDrag)
  // Start momentum animation
  momentumFrame = requestAnimationFrame(momentumStep)
}

function momentumStep() {
  // Friction factor
  const friction = 0.8
  velocity.x *= friction
  velocity.y *= friction
  x.value += velocity.x
  y.value += velocity.y
  // Stop if velocity is very low
  if (Math.abs(velocity.x) > 0.5 || Math.abs(velocity.y) > 0.5) {
    momentumFrame = requestAnimationFrame(momentumStep)
  } else {
    momentumFrame = null
  }
}
</script>
