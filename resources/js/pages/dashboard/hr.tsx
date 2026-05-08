import React, { useState, useEffect } from 'react';
import { Head } from '@inertiajs/react';
import { BarChart } from '@/components/charts/BarChart';
import { DoughnutChart } from '@/components/charts/DoughnutChart';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

export default function HRDashboard() {
    const [isLoading, setIsLoading] = useState(true);
    const [data, setData] = useState<{
        attendanceSummary: any;
        leaveStats: any;
    } | null>(null);

    useEffect(() => {
        fetch('/api/analytics/hr')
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

    const attendanceData = data ? {
        labels: data.attendanceSummary.labels,
        datasets: [
            {
                label: 'Employees',
                data: data.attendanceSummary.data,
                backgroundColor: [
                    'rgba(16, 185, 129, 0.8)', // Emerald - Present
                    'rgba(245, 158, 11, 0.8)', // Amber - Late
                    'rgba(239, 68, 68, 0.8)',  // Red - Absent
                ],
                borderRadius: 4,
            }
        ]
    } : null;

    const leaveData = data ? {
        labels: data.leaveStats.labels,
        datasets: [
            {
                data: data.leaveStats.data,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)', // Blue
                    'rgba(139, 92, 246, 0.8)', // Purple
                    'rgba(236, 72, 153, 0.8)', // Pink
                    'rgba(14, 165, 233, 0.8)', // Sky
                ],
                borderWidth: 0,
            }
        ]
    } : null;

    return (
        <div className="flex w-full flex-1 flex-col gap-6 p-8">
            <Head title="HR Dashboard" />
            
            <div>
                <h1 className="text-3xl font-bold tracking-tight text-foreground">HR Analytics</h1>
                <p className="mt-2 text-muted-foreground">Operational monitoring and employee management analytics.</p>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-4">
                <Card>
                    <CardHeader>
                        <CardTitle>Attendance Summary</CardTitle>
                        <CardDescription>Global attendance overview for the last 7 days.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <BarChart 
                            isLoading={isLoading} 
                            data={attendanceData} 
                            emptyTitle="No Attendance Data"
                            options={{
                                plugins: { legend: { display: false } },
                                scales: { x: { grid: { display: false } } }
                            }}
                        />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Leave Request Statistics</CardTitle>
                        <CardDescription>Distribution of leave request types.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <DoughnutChart 
                            isLoading={isLoading} 
                            data={leaveData} 
                            emptyTitle="No Leave Data"
                            height={300}
                        />
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}
