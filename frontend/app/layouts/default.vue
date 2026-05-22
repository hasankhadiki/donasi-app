<template>
  <div class="min-h-screen bg-slate-100 flex justify-center">
    <div class="w-full max-w-mobile bg-white shadow-xl min-h-screen flex flex-col">
      <LayoutAppHeader />
      <main class="flex-1">
        <slot />
      </main>
      <LayoutBottomNav />
    </div>
  </div>
</template>