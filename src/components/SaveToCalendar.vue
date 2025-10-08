<script setup>
const downloadICS = () => {
  const icsContent = `BEGIN:VCALENDAR
VERSION:2.0
BEGIN:VEVENT
SUMMARY:Nikki & Piero's Wedding
DTSTART:20260418T190000Z
DTEND:20260419T010000Z
DESCRIPTION:Celebrate with Nikki & Piero!
LOCATION:Concordia Club
END:VEVENT
END:VCALENDAR`;

  const blob = new Blob([icsContent], { type: 'text/calendar' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = "nikki-piero-wedding.ics";
  link.click();
};
</script>

<template>
  <button 
    class="inline-block mt-4 rounded bg-raspberry text-white hover:bg-seashell cursor-pointer py-2 px-5"
    @click="downloadICS">
    {{ $t('details.addToCalendar') }}
  </button>
</template>