<template>
  <div class="flex-1 bg-[#232528] rounded-2xl shadow-md p-3 flex flex-col min-w-[80px] gap-1 h-full">
    <div class="flex justify-start">
      <slot name="logo"></slot>
    </div>
    <div>
      <slot name="content"></slot>
    </div>
  </div>
</template>
