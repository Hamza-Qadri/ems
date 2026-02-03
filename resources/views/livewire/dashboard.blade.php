<div class="p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Card 1 -->
        <div class="card animate-fade-in" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                    <x-lucide-users class="w-6 h-6" />
                </div>
                <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-full">+12%</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Total Students</h3>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($totalStudents) }}</p>
        </div>

        <!-- Stat Card 2 -->
        <div class="card animate-fade-in" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <x-lucide-user-check class="w-6 h-6" />
                </div>
                <span class="text-xs font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-full">Stable</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Total Staff</h3>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($totalStaff) }}</p>
        </div>

        <!-- Stat Card 3 -->
        <div class="card animate-fade-in" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
                    <x-lucide-wallet class="w-6 h-6" />
                </div>
                <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-1 rounded-full">-3%</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Revenue (Monthly)</h3>
            <p class="text-2xl font-bold text-slate-800">${{ number_format($monthlyRevenue, 2) }}</p>
        </div>

        <!-- Stat Card 4 -->
        <div class="card animate-fade-in" style="animation-delay: 0.4s">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center">
                    <x-lucide-calendar class="w-6 h-6" />
                </div>
                <span class="text-xs font-bold text-indigo-500 bg-indigo-50 px-2 py-1 rounded-full">Next: 15th</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Upcoming Exams</h3>
            <p class="text-2xl font-bold text-slate-800">{{ $upcomingExamsCount }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Activity -->
        <div class="lg:col-span-2 card animate-fade-in" style="animation-delay: 0.5s">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-slate-800">Recent Activity</h3>
                <button class="text-indigo-600 text-sm font-semibold hover:underline">View All</button>
            </div>
            <div class="space-y-6">
                @forelse($recentActivity as $activity)
                <div class="flex gap-4">
                    <div class="w-10 h-10 bg-{{ $activity['color'] }}-50 text-{{ $activity['color'] }}-600 rounded-full flex items-center justify-center shrink-0">
                        @if($activity['icon'] == 'user-plus') <x-lucide-user-plus class="w-5 h-5" />
                        @elseif($activity['icon'] == 'dollar-sign') <x-lucide-dollar-sign class="w-5 h-5" />
                        @else <x-lucide-alert-circle class="w-5 h-5" />
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $activity['title'] }}</p>
                        <p class="text-xs text-slate-500">{{ $activity['description'] }}</p>
                        <p class="text-[10px] text-slate-400 mt-1">{{ $activity['time'] }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-500 text-center py-4">No recent activity found.</p>
                @endforelse
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card animate-fade-in" style="animation-delay: 0.6s">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('students.index') }}" class="flex flex-col items-center justify-center p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-indigo-50 hover:border-indigo-200 transition-all group">
                    <x-lucide-user-plus class="w-6 h-6 text-slate-400 group-hover:text-indigo-600 mb-2" />
                    <span class="text-xs font-semibold text-slate-600 group-hover:text-indigo-600">Add Student</span>
                </a>
                <a href="{{ route('attendance.index') }}" class="flex flex-col items-center justify-center p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-indigo-50 hover:border-indigo-200 transition-all group">
                    <x-lucide-calendar-plus class="w-6 h-6 text-slate-400 group-hover:text-indigo-600 mb-2" />
                    <span class="text-xs font-semibold text-slate-600 group-hover:text-indigo-600">Mark Attendance</span>
                </a>
                <a href="{{ route('exams.index') }}" class="flex flex-col items-center justify-center p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-indigo-50 hover:border-indigo-200 transition-all group">
                    <x-lucide-file-plus class="w-6 h-6 text-slate-400 group-hover:text-indigo-600 mb-2" />
                    <span class="text-xs font-semibold text-slate-600 group-hover:text-indigo-600">Create Exam</span>
                </a>
                <a href="{{ route('fees.index') }}" class="flex flex-col items-center justify-center p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:bg-indigo-50 hover:border-indigo-200 transition-all group">
                    <x-lucide-credit-card class="w-6 h-6 text-slate-400 group-hover:text-indigo-600 mb-2" />
                    <span class="text-xs font-semibold text-slate-600 group-hover:text-indigo-600">Collect Fee</span>
                </a>
            </div>
            
            <div class="mt-8 p-4 bg-indigo-600 rounded-2xl text-white relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-xs font-medium opacity-80 mb-1">System Status</p>
                    <p class="text-sm font-bold mb-4">All systems operational</p>
                    <div class="w-full bg-white/20 h-1 rounded-full overflow-hidden">
                        <div class="bg-white h-full w-[98%]"></div>
                    </div>
                </div>
                <x-lucide-shield-check class="absolute -right-4 -bottom-4 w-24 h-24 opacity-10" />
            </div>
        </div>
    </div>

    @if(auth()->user()->isAdmin())
    <!-- Student Batches Section -->
    <div class="mt-8 card animate-fade-in" style="animation-delay: 0.7s">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-slate-800">Student Batches</h3>
            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-full">
                {{ count($studentBatches) }} Active Batches
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="pb-4 font-semibold text-slate-600">Batch Code</th>
                        <th class="pb-4 font-semibold text-slate-600">Assigned Faculty</th>
                        <th class="pb-4 font-semibold text-slate-600">Student Count</th>
                        <th class="pb-4 font-semibold text-slate-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($studentBatches as $batch)
                    <tr class="group hover:bg-slate-50 transition-colors">
                        <td class="py-4">
                            <span class="font-bold text-slate-800">{{ $batch->batch_code }}</span>
                        </td>
                        <td class="py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                                    {{ substr($batch->faculty->name ?? 'N', 0, 1) }}
                                </div>
                                <span class="text-sm text-slate-700">{{ $batch->faculty->name ?? 'Not Assigned' }}</span>
                            </div>
                        </td>
                        <td class="py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden max-w-[100px]">
                                    <div class="h-full bg-indigo-500" style="width: {{ ($batch->student_count / 10) * 100 }}%"></div>
                                </div>
                                <span class="text-xs font-medium text-slate-600">{{ $batch->student_count }}/10</span>
                            </div>
                        </td>
                        <td class="py-4">
                            @if($batch->student_count >= 10)
                            <span class="px-2 py-1 bg-red-50 text-red-600 text-[10px] font-bold rounded-full uppercase">Full</span>
                            @else
                            <span class="px-2 py-1 bg-green-50 text-green-600 text-[10px] font-bold rounded-full uppercase">Available</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-500">No active batches found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
