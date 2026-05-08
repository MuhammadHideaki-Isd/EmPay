import React, { useState, useEffect } from 'react';
import { Head } from '@inertiajs/react';
import { LineChart } from '@/components/charts/LineChart';
import { DoughnutChart } from '@/components/charts/DoughnutChart';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

export default function EmployeeDashboard() {
    const [isLoading, setIsLoading] = useState(true);
    const [data, setData] = useState<{
        salaryHistory: any;
        attendancePerformance: any;
    } | null>(null);

    useEffect(() => {
        fetch('/api/analytics/employee')
            .then(res => res.json())
            .then(json => {
                setData(json);
                setIsLoading(false);
            })
            .catch(err => {
                console.error("Failed to fetch analytics:", err);
                setIsLoading(false);
            });
    }, []);

    const salaryData = data ? {
        labels: data.salaryHistory.labels,
        datasets: [
            {
                label: 'Net Salary (Rp)',
                data: data.salaryHistory.data,
                borderColor: 'rgb(59, 130, 246)', // Blue 500
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4,
            }
        ]
    } : null;

    const attendanceData = data ? {
        labels: data.attendancePerformance.labels,
        datasets: [
            {
                data: data.attendancePerformance.data,
                backgroundColor: [
                    'rgba(16, 185, 129, 0.8)', // Emerald - Present
                    'rgba(245, 158, 11, 0.8)', // Amber - Late
                    'rgba(239, 68, 68, 0.8)',  // Red - Absent
                ],
                borderWidth: 0,
            }
        ]
    } : null;

    return (
        <div className="flex w-full flex-1 flex-col gap-6 p-8">
            <Head title="Employee Dashboard" />
            
            <div>
                <h1 className="text-3xl font-bold tracking-tight text-foreground">My Dashboard</h1>
                <p className="mt-2 text-muted-foreground">Personal payroll and productivity overview.</p>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-4">
                <Card className="col-span-1 lg:col-span-2">
                    <CardHeader>
                        <CardTitle>Personal Salary History</CardTitle>
                        <CardDescription>Your net salary over the last 6 payroll periods.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <LineChart 
                            isLoading={isLoading} 
                            data={salaryData} 
                            emptyTitle="No Salary Data"
                            emptyDescription="You haven't received any payslips yet."
                        />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Attendance Performance</CardTitle>
                        <CardDescription>Your attendance record for this month.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <DoughnutChart 
                            isLoading={isLoading} 
                            data={attendanceData} 
                            emptyTitle="No Attendance Data"
                            height={250}
                        />
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}
