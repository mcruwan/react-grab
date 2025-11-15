@extends('layouts.app')

@section('title', 'UI Components Example')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">UI Components</h1>
        <p class="mt-2 text-sm text-gray-500">Examples of all UI components in the design system</p>
    </div>

    <!-- Buttons Section -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Buttons</h2>
        <div class="flex flex-wrap gap-3">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                Primary Button
            </button>
            <button class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Secondary Button
            </button>
            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                Danger Button
            </button>
            <a href="#" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                Link Button
            </a>
        </div>
    </div>

    <!-- Forms Section -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 mb-6" x-data="{ formDropdownOpen: false, formSelectedOption: '' }">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Form Elements</h2>
        <div class="space-y-4 max-w-md">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Text Input
                </label>
                <input 
                    type="text" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors"
                    placeholder="Enter text..."
                >
            </div>
            <div class="relative">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Select Dropdown
                </label>
                <div class="relative">
                    <button 
                        @click="formDropdownOpen = !formDropdownOpen"
                        @click.away="formDropdownOpen = false"
                        type="button"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-left text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors flex items-center justify-between"
                    >
                        <span x-text="formSelectedOption || 'Select an option'" class="text-gray-700"></span>
                        <svg class="w-4 h-4 text-gray-400" :class="{ 'rotate-180': formDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div 
                        x-show="formDropdownOpen"
                        x-transition
                        class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg"
                        style="display: none;"
                    >
                        <ul class="py-1">
                            <li>
                                <button 
                                    @click="formSelectedOption = ''; formDropdownOpen = false"
                                    type="button"
                                    :class="formSelectedOption === '' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                    class="w-full text-left px-3 py-2 text-sm"
                                >
                                    Select an option
                                </button>
                            </li>
                            <li>
                                <button 
                                    @click="formSelectedOption = 'Option 1'; formDropdownOpen = false"
                                    type="button"
                                    :class="formSelectedOption === 'Option 1' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                    class="w-full text-left px-3 py-2 text-sm"
                                >
                                    Option 1
                                </button>
                            </li>
                            <li>
                                <button 
                                    @click="formSelectedOption = 'Option 2'; formDropdownOpen = false"
                                    type="button"
                                    :class="formSelectedOption === 'Option 2' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                    class="w-full text-left px-3 py-2 text-sm"
                                >
                                    Option 2
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div>
                <label class="flex items-center">
                    <input 
                        type="checkbox" 
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                    >
                    <span class="ml-2 text-sm text-gray-700">Checkbox option</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Cards Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Simple Card</h3>
            <p class="text-sm text-gray-500">This is a simple card with content inside.</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Card with Header</h3>
            </div>
            <div class="px-6 py-4">
                <p class="text-sm text-gray-500">Card content goes here.</p>
            </div>
        </div>
    </div>

    <!-- Alerts Section -->
    <div class="space-y-3 mb-6">
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            ✓ Success message here
        </div>
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            ✗ Error message here
        </div>
        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg">
            ℹ Info message here
        </div>
    </div>

    <!-- Badges Section -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Badges</h2>
        <div class="flex flex-wrap gap-3">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                Active
            </span>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                Pending
            </span>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                New
            </span>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                Inactive
            </span>
        </div>
    </div>

    <!-- Data Cards Section -->
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Data Cards</h2>
        
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Users</p>
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-semibold text-gray-900">1,247</p>
                <p class="text-xs text-gray-500 mt-1">
                    <span class="text-green-600 font-medium">+12.5%</span> from last month
                </p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Revenue</p>
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-semibold text-gray-900">$45,231</p>
                <p class="text-xs text-gray-500 mt-1">
                    <span class="text-green-600 font-medium">+8.2%</span> from last month
                </p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Active Sessions</p>
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-semibold text-gray-900">342</p>
                <p class="text-xs text-gray-500 mt-1">
                    <span class="text-red-600 font-medium">-3.1%</span> from last month
                </p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Conversion Rate</p>
                    <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-semibold text-gray-900">3.24%</p>
                <p class="text-xs text-gray-500 mt-1">
                    <span class="text-green-600 font-medium">+0.5%</span> from last month
                </p>
            </div>
        </div>

        <!-- Metric Cards with Icons -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center space-x-3 mb-2">
                    <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-gray-500 truncate">Email Sent</p>
                        <p class="text-lg font-semibold text-gray-900">2,341</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500">
                    <span class="text-green-600 font-medium">+18.2%</span> vs last week
                </p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center space-x-3 mb-2">
                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-gray-500 truncate">Tasks Completed</p>
                        <p class="text-lg font-semibold text-gray-900">847</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500">
                    <span class="text-green-600 font-medium">+12.5%</span> vs last week
                </p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center space-x-3 mb-2">
                    <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-gray-500 truncate">Team Members</p>
                        <p class="text-lg font-semibold text-gray-900">124</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500">
                    <span class="text-gray-600 font-medium">No change</span> vs last week
                </p>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center space-x-3 mb-2">
                    <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-gray-500 truncate">Avg. Response Time</p>
                        <p class="text-lg font-semibold text-gray-900">2.4s</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500">
                    <span class="text-red-600 font-medium">-8.3%</span> vs last week
                </p>
            </div>
        </div>

        <!-- Transaction/Activity Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">Payment Received</p>
                        <p class="text-xs text-gray-500 mt-0.5">From John Doe</p>
                        <p class="text-xs text-gray-500 mt-0.5">Transaction ID: #TX-2024-001</p>
                    </div>
                    <div class="flex flex-col items-end space-y-1 flex-shrink-0">
                        <span class="text-sm font-semibold text-green-600">+$1,250</span>
                        <span class="text-xs text-gray-500">2 hours ago</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">New User Registered</p>
                        <p class="text-xs text-gray-500 mt-0.5">Jane Smith</p>
                        <p class="text-xs text-gray-500 mt-0.5">User ID: #USR-2024-089</p>
                    </div>
                    <div class="flex flex-col items-end space-y-1 flex-shrink-0">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            New
                        </span>
                        <span class="text-xs text-gray-500">5 hours ago</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">System Alert</p>
                        <p class="text-xs text-gray-500 mt-0.5">High CPU usage detected</p>
                        <p class="text-xs text-gray-500 mt-0.5">Server: web-server-01</p>
                    </div>
                    <div class="flex flex-col items-end space-y-1 flex-shrink-0">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                            Warning
                        </span>
                        <span class="text-xs text-gray-500">1 day ago</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900">Report Generated</p>
                        <p class="text-xs text-gray-500 mt-0.5">Monthly sales report</p>
                        <p class="text-xs text-gray-500 mt-0.5">File: sales-report-nov-2024.pdf</p>
                    </div>
                    <div class="flex flex-col items-end space-y-1 flex-shrink-0">
                        <span class="text-sm font-medium text-gray-600">PDF</span>
                        <span class="text-xs text-gray-500">3 days ago</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Educators Data Table Section -->
    @php
        $educators = [
            ['name' => 'Dr. Sarah Johnson', 'email' => 'sarah.johnson@university.edu', 'phone' => '+1-555-0101', 'specialization' => 'Mathematics', 'qualifications' => 'Ph.D. Mathematics', 'experience' => '15 years', 'status' => 'active'],
            ['name' => 'Prof. Michael Chen', 'email' => 'm.chen@college.edu', 'phone' => '+1-555-0102', 'specialization' => 'Computer Science', 'qualifications' => 'M.S. Computer Science', 'experience' => '12 years', 'status' => 'active'],
            ['name' => 'Dr. Emily Rodriguez', 'email' => 'emily.rodriguez@school.edu', 'phone' => '+1-555-0103', 'specialization' => 'Biology', 'qualifications' => 'Ph.D. Biology', 'experience' => '18 years', 'status' => 'active'],
            ['name' => 'Mr. James Wilson', 'email' => 'j.wilson@institute.edu', 'phone' => '+1-555-0104', 'specialization' => 'Physics', 'qualifications' => 'M.S. Physics', 'experience' => '8 years', 'status' => 'pending'],
            ['name' => 'Dr. Lisa Anderson', 'email' => 'lisa.anderson@university.edu', 'phone' => '+1-555-0105', 'specialization' => 'Chemistry', 'qualifications' => 'Ph.D. Chemistry', 'experience' => '20 years', 'status' => 'active'],
            ['name' => 'Prof. David Brown', 'email' => 'd.brown@college.edu', 'phone' => '+1-555-0106', 'specialization' => 'English Literature', 'qualifications' => 'Ph.D. English', 'experience' => '14 years', 'status' => 'active'],
            ['name' => 'Ms. Jennifer Martinez', 'email' => 'j.martinez@school.edu', 'phone' => '+1-555-0107', 'specialization' => 'History', 'qualifications' => 'M.A. History', 'experience' => '6 years', 'status' => 'pending'],
            ['name' => 'Dr. Robert Taylor', 'email' => 'robert.taylor@university.edu', 'phone' => '+1-555-0108', 'specialization' => 'Engineering', 'qualifications' => 'Ph.D. Engineering', 'experience' => '22 years', 'status' => 'active'],
            ['name' => 'Prof. Amanda White', 'email' => 'a.white@college.edu', 'phone' => '+1-555-0109', 'specialization' => 'Psychology', 'qualifications' => 'Ph.D. Psychology', 'experience' => '16 years', 'status' => 'active'],
            ['name' => 'Mr. Christopher Lee', 'email' => 'c.lee@institute.edu', 'phone' => '+1-555-0110', 'specialization' => 'Economics', 'qualifications' => 'M.A. Economics', 'experience' => '9 years', 'status' => 'inactive'],
            ['name' => 'Dr. Maria Garcia', 'email' => 'maria.garcia@university.edu', 'phone' => '+1-555-0111', 'specialization' => 'Spanish', 'qualifications' => 'Ph.D. Spanish Literature', 'experience' => '13 years', 'status' => 'active'],
            ['name' => 'Prof. Thomas Moore', 'email' => 't.moore@college.edu', 'phone' => '+1-555-0112', 'specialization' => 'Geography', 'qualifications' => 'M.S. Geography', 'experience' => '11 years', 'status' => 'active'],
            ['name' => 'Dr. Patricia Harris', 'email' => 'patricia.harris@school.edu', 'phone' => '+1-555-0113', 'specialization' => 'Art History', 'qualifications' => 'Ph.D. Art History', 'experience' => '17 years', 'status' => 'active'],
            ['name' => 'Ms. Linda Clark', 'email' => 'l.clark@institute.edu', 'phone' => '+1-555-0114', 'specialization' => 'Music', 'qualifications' => 'M.A. Music', 'experience' => '7 years', 'status' => 'pending'],
            ['name' => 'Dr. William Lewis', 'email' => 'w.lewis@university.edu', 'phone' => '+1-555-0115', 'specialization' => 'Philosophy', 'qualifications' => 'Ph.D. Philosophy', 'experience' => '19 years', 'status' => 'active'],
            ['name' => 'Prof. Barbara Walker', 'email' => 'b.walker@college.edu', 'phone' => '+1-555-0116', 'specialization' => 'Sociology', 'qualifications' => 'Ph.D. Sociology', 'experience' => '15 years', 'status' => 'active'],
            ['name' => 'Mr. Daniel Hall', 'email' => 'd.hall@school.edu', 'phone' => '+1-555-0117', 'specialization' => 'Physical Education', 'qualifications' => 'B.S. Physical Education', 'experience' => '5 years', 'status' => 'pending'],
            ['name' => 'Dr. Nancy Allen', 'email' => 'nancy.allen@university.edu', 'phone' => '+1-555-0118', 'specialization' => 'Statistics', 'qualifications' => 'Ph.D. Statistics', 'experience' => '21 years', 'status' => 'active'],
            ['name' => 'Prof. Mark Young', 'email' => 'm.young@college.edu', 'phone' => '+1-555-0119', 'specialization' => 'Business', 'qualifications' => 'M.B.A.', 'experience' => '10 years', 'status' => 'active'],
            ['name' => 'Ms. Karen King', 'email' => 'k.king@institute.edu', 'phone' => '+1-555-0120', 'specialization' => 'French', 'qualifications' => 'M.A. French', 'experience' => '8 years', 'status' => 'inactive'],
            ['name' => 'Dr. Steven Wright', 'email' => 's.wright@university.edu', 'phone' => '+1-555-0121', 'specialization' => 'Geology', 'qualifications' => 'Ph.D. Geology', 'experience' => '23 years', 'status' => 'active'],
            ['name' => 'Prof. Michelle Lopez', 'email' => 'm.lopez@college.edu', 'phone' => '+1-555-0122', 'specialization' => 'Political Science', 'qualifications' => 'Ph.D. Political Science', 'experience' => '14 years', 'status' => 'active'],
            ['name' => 'Dr. Kevin Hill', 'email' => 'k.hill@school.edu', 'phone' => '+1-555-0123', 'specialization' => 'Astronomy', 'qualifications' => 'Ph.D. Astronomy', 'experience' => '16 years', 'status' => 'active'],
            ['name' => 'Ms. Rachel Scott', 'email' => 'r.scott@institute.edu', 'phone' => '+1-555-0124', 'specialization' => 'Drama', 'qualifications' => 'M.F.A. Drama', 'experience' => '6 years', 'status' => 'pending'],
            ['name' => 'Dr. Jason Green', 'email' => 'j.green@university.edu', 'phone' => '+1-555-0125', 'specialization' => 'Environmental Science', 'qualifications' => 'Ph.D. Environmental Science', 'experience' => '18 years', 'status' => 'active'],
            ['name' => 'Prof. Stephanie Adams', 'email' => 's.adams@college.edu', 'phone' => '+1-555-0126', 'specialization' => 'Linguistics', 'qualifications' => 'Ph.D. Linguistics', 'experience' => '12 years', 'status' => 'active'],
            ['name' => 'Mr. Ryan Baker', 'email' => 'r.baker@school.edu', 'phone' => '+1-555-0127', 'specialization' => 'Journalism', 'qualifications' => 'M.A. Journalism', 'experience' => '9 years', 'status' => 'inactive'],
            ['name' => 'Dr. Nicole Nelson', 'email' => 'n.nelson@university.edu', 'phone' => '+1-555-0128', 'specialization' => 'Anthropology', 'qualifications' => 'Ph.D. Anthropology', 'experience' => '20 years', 'status' => 'active'],
            ['name' => 'Prof. Brandon Carter', 'email' => 'b.carter@college.edu', 'phone' => '+1-555-0129', 'specialization' => 'Architecture', 'qualifications' => 'M.Arch.', 'experience' => '11 years', 'status' => 'active'],
            ['name' => 'Ms. Samantha Mitchell', 'email' => 's.mitchell@institute.edu', 'phone' => '+1-555-0130', 'specialization' => 'Graphic Design', 'qualifications' => 'B.F.A. Graphic Design', 'experience' => '4 years', 'status' => 'pending'],
            ['name' => 'Dr. Justin Perez', 'email' => 'j.perez@university.edu', 'phone' => '+1-555-0131', 'specialization' => 'Biochemistry', 'qualifications' => 'Ph.D. Biochemistry', 'experience' => '17 years', 'status' => 'active'],
            ['name' => 'Prof. Lauren Roberts', 'email' => 'l.roberts@college.edu', 'phone' => '+1-555-0132', 'specialization' => 'Marketing', 'qualifications' => 'M.B.A. Marketing', 'experience' => '13 years', 'status' => 'active'],
            ['name' => 'Dr. Eric Turner', 'email' => 'e.turner@school.edu', 'phone' => '+1-555-0133', 'specialization' => 'Neuroscience', 'qualifications' => 'Ph.D. Neuroscience', 'experience' => '19 years', 'status' => 'active'],
            ['name' => 'Ms. Ashley Phillips', 'email' => 'a.phillips@institute.edu', 'phone' => '+1-555-0134', 'specialization' => 'Nutrition', 'qualifications' => 'M.S. Nutrition', 'experience' => '8 years', 'status' => 'pending'],
            ['name' => 'Dr. Joshua Campbell', 'email' => 'j.campbell@university.edu', 'phone' => '+1-555-0135', 'specialization' => 'Marine Biology', 'qualifications' => 'Ph.D. Marine Biology', 'experience' => '22 years', 'status' => 'active'],
            ['name' => 'Prof. Megan Parker', 'email' => 'm.parker@college.edu', 'phone' => '+1-555-0136', 'specialization' => 'Criminology', 'qualifications' => 'Ph.D. Criminology', 'experience' => '15 years', 'status' => 'active'],
            ['name' => 'Mr. Tyler Evans', 'email' => 't.evans@school.edu', 'phone' => '+1-555-0137', 'specialization' => 'Sports Science', 'qualifications' => 'M.S. Sports Science', 'experience' => '7 years', 'status' => 'inactive'],
            ['name' => 'Dr. Brittany Edwards', 'email' => 'b.edwards@university.edu', 'phone' => '+1-555-0138', 'specialization' => 'Public Health', 'qualifications' => 'Ph.D. Public Health', 'experience' => '16 years', 'status' => 'active'],
            ['name' => 'Prof. Jordan Collins', 'email' => 'j.collins@college.edu', 'phone' => '+1-555-0139', 'specialization' => 'International Relations', 'qualifications' => 'Ph.D. International Relations', 'experience' => '14 years', 'status' => 'active'],
            ['name' => 'Ms. Taylor Stewart', 'email' => 't.stewart@institute.edu', 'phone' => '+1-555-0140', 'specialization' => 'Fashion Design', 'qualifications' => 'B.F.A. Fashion Design', 'experience' => '5 years', 'status' => 'pending'],
            ['name' => 'Dr. Cameron Sanchez', 'email' => 'c.sanchez@university.edu', 'phone' => '+1-555-0141', 'specialization' => 'Genetics', 'qualifications' => 'Ph.D. Genetics', 'experience' => '24 years', 'status' => 'active'],
            ['name' => 'Prof. Morgan Morris', 'email' => 'm.morris@college.edu', 'phone' => '+1-555-0142', 'specialization' => 'Theology', 'qualifications' => 'Ph.D. Theology', 'experience' => '18 years', 'status' => 'active'],
            ['name' => 'Dr. Alex Rogers', 'email' => 'a.rogers@school.edu', 'phone' => '+1-555-0143', 'specialization' => 'Forensic Science', 'qualifications' => 'Ph.D. Forensic Science', 'experience' => '13 years', 'status' => 'active'],
            ['name' => 'Ms. Casey Reed', 'email' => 'c.reed@institute.edu', 'phone' => '+1-555-0144', 'specialization' => 'Interior Design', 'qualifications' => 'B.F.A. Interior Design', 'experience' => '6 years', 'status' => 'pending'],
            ['name' => 'Dr. Jordan Cook', 'email' => 'j.cook@university.edu', 'phone' => '+1-555-0145', 'specialization' => 'Veterinary Science', 'qualifications' => 'D.V.M.', 'experience' => '20 years', 'status' => 'active'],
            ['name' => 'Prof. Riley Bailey', 'email' => 'r.bailey@college.edu', 'phone' => '+1-555-0146', 'specialization' => 'Library Science', 'qualifications' => 'M.L.S.', 'experience' => '11 years', 'status' => 'active'],
            ['name' => 'Dr. Avery Ward', 'email' => 'a.ward@school.edu', 'phone' => '+1-555-0147', 'specialization' => 'Dentistry', 'qualifications' => 'D.D.S.', 'experience' => '17 years', 'status' => 'active'],
            ['name' => 'Mr. Quinn Torres', 'email' => 'q.torres@institute.edu', 'phone' => '+1-555-0148', 'specialization' => 'Photography', 'qualifications' => 'B.F.A. Photography', 'experience' => '4 years', 'status' => 'inactive'],
            ['name' => 'Dr. Skylar Peterson', 'email' => 's.peterson@university.edu', 'phone' => '+1-555-0149', 'specialization' => 'Veterinary Medicine', 'qualifications' => 'D.V.M.', 'experience' => '21 years', 'status' => 'active'],
            ['name' => 'Prof. Sage Gray', 'email' => 's.gray@college.edu', 'phone' => '+1-555-0150', 'specialization' => 'Social Work', 'qualifications' => 'M.S.W.', 'experience' => '12 years', 'status' => 'active'],
        ];
    @endphp
    <script>
        window.educatorsData = @json($educators ?? []);
    </script>
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden mb-6 w-full" 
         x-data="{
            search: '', 
            statusFilter: '', 
            specializationFilter: '', 
            qualificationFilter: '',
            experienceMin: '',
            experienceMax: '',
            showAdvancedFilters: false,
            specializationDropdownOpen: false,
            specializationSearch: '',
            qualificationDropdownOpen: false,
            qualificationSearch: '',
            statusDropdownOpen: false,
            educatorsData: [],
            sortColumn: '',
            sortDirection: 'asc',
            specializations: ['Mathematics', 'Computer Science', 'Biology', 'Physics', 'Chemistry', 'English Literature', 'History', 'Engineering', 'Psychology', 'Economics', 'Spanish', 'Geography', 'Art History', 'Music', 'Philosophy', 'Sociology', 'Statistics', 'Business', 'Political Science', 'Astronomy'],
            qualifications: [
                { value: 'Ph.D.', label: 'Ph.D.' },
                { value: 'M.S.', label: 'M.S. (Master of Science)' },
                { value: 'M.A.', label: 'M.A. (Master of Arts)' },
                { value: 'M.B.A.', label: 'M.B.A.' },
                { value: 'M.F.A.', label: 'M.F.A.' },
                { value: 'M.Arch.', label: 'M.Arch.' },
                { value: 'M.L.S.', label: 'M.L.S.' },
                { value: 'M.S.W.', label: 'M.S.W.' },
                { value: 'D.V.M.', label: 'D.V.M.' },
                { value: 'D.D.S.', label: 'D.D.S.' },
                { value: 'B.S.', label: 'B.S.' },
                { value: 'B.F.A.', label: 'B.F.A.' }
            ],
            get filteredSpecializations() {
                if (!this.specializationSearch) return this.specializations;
                return this.specializations.filter(s => s.toLowerCase().includes(this.specializationSearch.toLowerCase()));
            },
            get filteredQualifications() {
                if (!this.qualificationSearch) return this.qualifications;
                return this.qualifications.filter(q => q.label.toLowerCase().includes(this.qualificationSearch.toLowerCase()));
            },
            get selectedQualificationLabel() {
                if (!this.qualificationFilter) return 'All Qualifications';
                const q = this.qualifications.find(q => q.value === this.qualificationFilter);
                return q ? q.label : 'All Qualifications';
            },
            sortBy(column) {
                if (this.sortColumn === column) {
                    this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sortColumn = column;
                    this.sortDirection = 'asc';
                }
            },
            isSorted(column) {
                return this.sortColumn === column;
            },
            getSortDirection(column) {
                if (this.sortColumn !== column) return '';
                return this.sortDirection;
            },
            get filteredData() {
                if (!this.educatorsData || this.educatorsData.length === 0) return [];
                return this.educatorsData.filter(edu => {
                    // Search filter
                    if (this.search && this.search.trim() !== '') {
                        const searchLower = this.search.toLowerCase().trim();
                        const searchable = ((edu.name || '') + ' ' + (edu.email || '') + ' ' + (edu.specialization || '')).toLowerCase();
                        if (!searchable.includes(searchLower)) return false;
                    }
                    // Status filter
                    if (this.statusFilter && edu.status !== this.statusFilter) return false;
                    // Specialization filter
                    if (this.specializationFilter && edu.specialization !== this.specializationFilter) return false;
                    // Qualification filter
                    if (this.qualificationFilter) {
                        const qualType = (edu.qualifications || '').split(' ')[0];
                        if (qualType !== this.qualificationFilter) return false;
                    }
                    // Experience filters
                    const expNum = parseInt((edu.experience || '').replace(/[^0-9]/g, '')) || 0;
                    if (this.experienceMin && !isNaN(parseInt(this.experienceMin))) {
                        if (expNum < parseInt(this.experienceMin)) return false;
                    }
                    if (this.experienceMax && !isNaN(parseInt(this.experienceMax))) {
                        if (expNum > parseInt(this.experienceMax)) return false;
                    }
                    return true;
                });
            },
            get sortedData() {
                if (!this.sortColumn || this.filteredData.length === 0) return this.filteredData;
                
                return [...this.filteredData].sort((a, b) => {
                    let aVal, bVal;
                    
                    switch(this.sortColumn) {
                        case 'name':
                            aVal = (a.name || '').toLowerCase();
                            bVal = (b.name || '').toLowerCase();
                            break;
                        case 'email':
                            aVal = (a.email || '').toLowerCase();
                            bVal = (b.email || '').toLowerCase();
                            break;
                        case 'specialization':
                            aVal = (a.specialization || '').toLowerCase();
                            bVal = (b.specialization || '').toLowerCase();
                            break;
                        case 'qualifications':
                            aVal = (a.qualifications || '').toLowerCase();
                            bVal = (b.qualifications || '').toLowerCase();
                            break;
                        case 'experience':
                            aVal = parseInt((a.experience || '').replace(/[^0-9]/g, '')) || 0;
                            bVal = parseInt((b.experience || '').replace(/[^0-9]/g, '')) || 0;
                            break;
                        case 'status':
                            aVal = (a.status || '').toLowerCase();
                            bVal = (b.status || '').toLowerCase();
                            break;
                        default:
                            return 0;
                    }
                    
                    if (aVal < bVal) return this.sortDirection === 'asc' ? -1 : 1;
                    if (aVal > bVal) return this.sortDirection === 'asc' ? 1 : -1;
                    return 0;
                });
            },
            get visibleCount() {
                return this.filteredData.length;
            }
         }"
         x-init="educatorsData = window.educatorsData || []">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Educators Database</h2>
                    <div class="flex items-center gap-3 mt-1">
                        <p class="text-sm text-gray-500">Showing <span class="font-semibold text-gray-900" x-text="visibleCount"></span> of <span class="font-semibold text-gray-900">50</span> educators</p>
                        <span x-show="search || statusFilter || specializationFilter || qualificationFilter || experienceMin || experienceMax" 
                              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            Filtered
                        </span>
                    </div>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                    Add Educator
                </button>
            </div>
        </div>
        
        <!-- Search and Filter Bar -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <!-- Basic Filters Row -->
            <div class="mb-4">
                <div class="flex flex-row items-end gap-4">
                    <!-- Search Input -->
                    <div class="flex-1 min-w-0">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Search</label>
                        <input 
                            type="text" 
                            x-model="search"
                            placeholder="Search by name, email, or specialization..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors text-sm"
                        >
                    </div>
                    
                    <!-- Status Dropdown -->
                    <div class="w-56">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                        <div class="relative">
                            <button 
                                @click="statusDropdownOpen = !statusDropdownOpen"
                                @click.away="statusDropdownOpen = false"
                                type="button"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-left text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors flex items-center justify-between"
                            >
                                <span x-text="statusFilter === 'active' ? 'Active' : statusFilter === 'pending' ? 'Pending' : statusFilter === 'inactive' ? 'Inactive' : 'All Status'" class="text-gray-700"></span>
                                <svg class="w-4 h-4 text-gray-400" :class="{ 'rotate-180': statusDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div 
                                x-show="statusDropdownOpen"
                                x-transition
                                class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg"
                                style="display: none;"
                            >
                                <ul class="py-1">
                                    <li>
                                        <button 
                                            @click="statusFilter = ''; statusDropdownOpen = false"
                                            type="button"
                                            :class="statusFilter === '' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full text-left px-3 py-2 text-sm"
                                        >
                                            All Status
                                        </button>
                                    </li>
                                    <li>
                                        <button 
                                            @click="statusFilter = 'active'; statusDropdownOpen = false"
                                            type="button"
                                            :class="statusFilter === 'active' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full text-left px-3 py-2 text-sm"
                                        >
                                            Active
                                        </button>
                                    </li>
                                    <li>
                                        <button 
                                            @click="statusFilter = 'pending'; statusDropdownOpen = false"
                                            type="button"
                                            :class="statusFilter === 'pending' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full text-left px-3 py-2 text-sm"
                                        >
                                            Pending
                                        </button>
                                    </li>
                                    <li>
                                        <button 
                                            @click="statusFilter = 'inactive'; statusDropdownOpen = false"
                                            type="button"
                                            :class="statusFilter === 'inactive' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full text-left px-3 py-2 text-sm"
                                        >
                                            Inactive
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Advanced Filters Toggle Button -->
                    <div class="w-auto">
                        <button 
                            @click="showAdvancedFilters = !showAdvancedFilters"
                            class="w-auto px-4 py-2 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 text-sm font-medium text-gray-700 transition-colors flex items-center justify-center gap-2 whitespace-nowrap h-[38px]"
                        >
                            <span x-text="showAdvancedFilters ? 'Hide' : 'Show'"></span>
                            <span>Advanced Filters</span>
                            <svg class="w-4 h-4" :class="{ 'rotate-180': showAdvancedFilters }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Advanced Filters (Collapsible) -->
            <div 
                x-show="showAdvancedFilters"
                x-transition
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 pt-4 border-t border-gray-200"
                style="display: none;"
            >
                <div class="relative">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Specialization</label>
                    <div class="relative">
                        <button 
                            @click="specializationDropdownOpen = !specializationDropdownOpen; specializationSearch = ''"
                            @click.away="specializationDropdownOpen = false"
                            type="button"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-left text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors flex items-center justify-between"
                        >
                            <span x-text="specializationFilter || 'All Specializations'" class="text-gray-700"></span>
                            <svg class="w-4 h-4 text-gray-400" :class="{ 'rotate-180': specializationDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div 
                            x-show="specializationDropdownOpen"
                            x-transition
                            class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-auto"
                            style="display: none;"
                        >
                            <div class="p-2 border-b border-gray-200 sticky top-0 bg-white">
                                <input 
                                    type="text"
                                    x-model="specializationSearch"
                                    @click.stop
                                    placeholder="Search specializations..."
                                    class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                >
                            </div>
                            <ul class="py-1">
                                <li>
                                    <button 
                                        @click="specializationFilter = ''; specializationDropdownOpen = false"
                                        type="button"
                                        :class="specializationFilter === '' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                        class="w-full text-left px-3 py-2 text-sm"
                                    >
                                        All Specializations
                                    </button>
                                </li>
                                <template x-for="spec in filteredSpecializations" :key="spec">
                                    <li>
                                        <button 
                                            @click="specializationFilter = spec; specializationDropdownOpen = false"
                                            type="button"
                                            :class="specializationFilter === spec ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full text-left px-3 py-2 text-sm"
                                        >
                                            <span x-text="spec"></span>
                                        </button>
                                    </li>
                                </template>
                                <li x-show="filteredSpecializations.length === 0" class="px-3 py-2 text-sm text-gray-500">
                                    No specializations found
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Qualification Type</label>
                    <div class="relative">
                        <button 
                            @click="qualificationDropdownOpen = !qualificationDropdownOpen; qualificationSearch = ''"
                            @click.away="qualificationDropdownOpen = false"
                            type="button"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-white text-left text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors flex items-center justify-between"
                        >
                            <span x-text="selectedQualificationLabel" class="text-gray-700"></span>
                            <svg class="w-4 h-4 text-gray-400" :class="{ 'rotate-180': qualificationDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div 
                            x-show="qualificationDropdownOpen"
                            x-transition
                            class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-auto"
                            style="display: none;"
                        >
                            <div class="p-2 border-b border-gray-200 sticky top-0 bg-white">
                                <input 
                                    type="text"
                                    x-model="qualificationSearch"
                                    @click.stop
                                    placeholder="Search qualifications..."
                                    class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                >
                            </div>
                            <ul class="py-1">
                                <li>
                                    <button 
                                        @click="qualificationFilter = ''; qualificationDropdownOpen = false"
                                        type="button"
                                        :class="qualificationFilter === '' ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                        class="w-full text-left px-3 py-2 text-sm"
                                    >
                                        All Qualifications
                                    </button>
                                </li>
                                <template x-for="qual in filteredQualifications" :key="qual.value">
                                    <li>
                                        <button 
                                            @click="qualificationFilter = qual.value; qualificationDropdownOpen = false"
                                            type="button"
                                            :class="qualificationFilter === qual.value ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-50'"
                                            class="w-full text-left px-3 py-2 text-sm"
                                        >
                                            <span x-text="qual.label"></span>
                                        </button>
                                    </li>
                                </template>
                                <li x-show="filteredQualifications.length === 0" class="px-3 py-2 text-sm text-gray-500">
                                    No qualifications found
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Min Experience (Years)</label>
                    <input 
                        type="number" 
                        x-model="experienceMin"
                        placeholder="e.g. 5"
                        min="0"
                        max="30"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors text-sm"
                    >
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Max Experience (Years)</label>
                    <input 
                        type="number" 
                        x-model="experienceMax"
                        placeholder="e.g. 20"
                        min="0"
                        max="30"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-colors text-sm"
                    >
                </div>
            </div>

            <!-- Clear Filters Button -->
            <div 
                x-show="search || statusFilter || specializationFilter || qualificationFilter || experienceMin || experienceMax"
                class="mt-4 pt-4 border-t border-gray-200"
                style="display: none;"
            >
                <button 
                    @click="search = ''; statusFilter = ''; specializationFilter = ''; qualificationFilter = ''; experienceMin = ''; experienceMax = '';"
                    class="text-sm text-gray-600 hover:text-gray-900 font-medium flex items-center space-x-1"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <span>Clear All Filters</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden shadow-sm ring-1 ring-black ring-opacity-5">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="sticky left-0 z-10 bg-gray-50 px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-200 whitespace-nowrap">
                                    <button @click="sortBy('name')" class="flex items-center space-x-1 hover:text-gray-700 transition-colors group w-full text-left">
                                        <span>Name</span>
                                        <svg class="w-4 h-4 transition-transform flex-shrink-0" :class="isSorted('name') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600'" :style="isSorted('name') && getSortDirection('name') === 'desc' ? 'transform: rotate(180deg)' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    <button @click="sortBy('email')" class="flex items-center space-x-1 hover:text-gray-700 transition-colors group">
                                        <span>Contact</span>
                                        <svg class="w-4 h-4 transition-transform flex-shrink-0" :class="isSorted('email') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600'" :style="isSorted('email') && getSortDirection('email') === 'desc' ? 'transform: rotate(180deg)' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    <button @click="sortBy('specialization')" class="flex items-center space-x-1 hover:text-gray-700 transition-colors group">
                                        <span>Specialization</span>
                                        <svg class="w-4 h-4 transition-transform flex-shrink-0" :class="isSorted('specialization') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600'" :style="isSorted('specialization') && getSortDirection('specialization') === 'desc' ? 'transform: rotate(180deg)' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    <button @click="sortBy('qualifications')" class="flex items-center space-x-1 hover:text-gray-700 transition-colors group">
                                        <span>Qualifications</span>
                                        <svg class="w-4 h-4 transition-transform flex-shrink-0" :class="isSorted('qualifications') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600'" :style="isSorted('qualifications') && getSortDirection('qualifications') === 'desc' ? 'transform: rotate(180deg)' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    <button @click="sortBy('experience')" class="flex items-center space-x-1 hover:text-gray-700 transition-colors group">
                                        <span>Experience</span>
                                        <svg class="w-4 h-4 transition-transform flex-shrink-0" :class="isSorted('experience') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600'" :style="isSorted('experience') && getSortDirection('experience') === 'desc' ? 'transform: rotate(180deg)' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    <button @click="sortBy('status')" class="flex items-center space-x-1 hover:text-gray-700 transition-colors group">
                                        <span>Status</span>
                                        <svg class="w-4 h-4 transition-transform flex-shrink-0" :class="isSorted('status') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600'" :style="isSorted('status') && getSortDirection('status') === 'desc' ? 'transform: rotate(180deg)' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                                        </svg>
                                    </button>
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="educator in sortedData" :key="educator.email">
                        <tr class="hover:bg-gray-50 transition-colors bg-white group">
                            <td class="sticky left-0 z-10 bg-white group-hover:bg-gray-50 px-6 py-4 border-r border-gray-200 transition-colors whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900" x-text="educator.name"></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900" x-text="educator.email"></div>
                                <div class="text-sm text-gray-500 mt-0.5" x-text="educator.phone"></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900" x-text="educator.specialization"></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900" x-text="educator.qualifications"></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500" x-text="educator.experience"></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <template x-if="educator.status === 'active'">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                </template>
                                <template x-if="educator.status === 'pending'">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                        Pending
                                    </span>
                                </template>
                                <template x-if="educator.status === 'inactive'">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Inactive
                                    </span>
                                </template>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-3">
                                    <a href="#" class="text-blue-600 hover:text-blue-900">View</a>
                                    <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="sortedData.length === 0">
                        <td colspan="8" class="px-6 py-8 text-center text-sm text-gray-500">
                            No educators found matching your filters.
                        </td>
                    </tr>
                </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Table Footer with Stats -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-between text-sm text-gray-500">
                <div>
                    <span x-show="!search && !statusFilter && !specializationFilter && !qualificationFilter && !experienceMin && !experienceMax">
                        Showing <span class="font-medium text-gray-900" x-text="visibleCount"></span> of <span class="font-medium text-gray-900">50</span> educators
                    </span>
                    <span x-show="search || statusFilter || specializationFilter || qualificationFilter || experienceMin || experienceMax">
                        Showing <span class="font-medium text-gray-900" x-text="visibleCount"></span> of <span class="font-medium text-gray-900">50</span> educators
                        <span class="text-amber-600 ml-2">(Filtered)</span>
                    </span>
                </div>
                <div class="flex items-center space-x-2">
                    <button class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>Previous</button>
                    <button class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Example (Alpine.js) -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6" x-data="{ open: false }">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Modal Example</h2>
        <button 
            @click="open = true" 
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm"
        >
            Open Modal
        </button>
        
        <div 
            x-show="open"
            @click.away="open = false"
            x-transition
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            style="display: none;"
        >
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4" @click.stop>
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Modal Title</h3>
                </div>
                <div class="px-6 py-4">
                    <p class="text-sm text-gray-500">This is a modal example using Alpine.js. Click outside to close.</p>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
                    <button 
                        @click="open = false" 
                        class="px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors"
                    >
                        Cancel
                    </button>
                    <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

