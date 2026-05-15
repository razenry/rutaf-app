<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <flux:card class="flex flex-col gap-2">
                <flux:heading size="sm" class="text-zinc-500">Total Students</flux:heading>
                <flux:subheading size="xl" class="font-bold">1,234</flux:subheading>
                <flux:badge color="green" size="sm">+12% from last month</flux:badge>
            </flux:card>
            <flux:card class="flex flex-col gap-2">
                <flux:heading size="sm" class="text-zinc-500">Today's Attendance</flux:heading>
                <flux:subheading size="xl" class="font-bold">98%</flux:subheading>
                <flux:badge color="blue" size="sm">Stable</flux:badge>
            </flux:card>
            <flux:card class="flex flex-col gap-2">
                <flux:heading size="sm" class="text-zinc-500">Tahfiz Progress</flux:heading>
                <flux:subheading size="xl" class="font-bold">45 Juz</flux:subheading>
                <flux:badge color="purple" size="sm">New Milestone</flux:badge>
            </flux:card>
        </div>
        <flux:card class="relative h-full flex-1 overflow-hidden">
            <flux:heading>Recent Activity</flux:heading>
            <flux:subheading>Monitor the latest updates from teachers and guardians.</flux:subheading>
            <div class="mt-4 space-y-4">
                <div class="flex items-center gap-4">
                    <flux:avatar src="https://ui-avatars.com/api/?name=Ustadz+Ahmad" />
                    <div>
                        <flux:text class="font-medium">Ustadz Ahmad marked attendance for Class 10A</flux:text>
                        <flux:text size="sm" class="text-zinc-500">2 minutes ago</flux:text>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <flux:avatar src="https://ui-avatars.com/api/?name=Guardian+Siti" />
                    <div>
                        <flux:text class="font-medium">Guardian Siti paid the syahriyah for Student Ali</flux:text>
                        <flux:text size="sm" class="text-zinc-500">15 minutes ago</flux:text>
                    </div>
                </div>
            </div>
        </flux:card>
    </div>
</x-layouts::app>
