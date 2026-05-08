import React, { useState, useEffect } from 'react';
import { Head } from '@inertiajs/react';
import { LineChart } from '@/components/charts/LineChart';
import { DoughnutChart } from '@/components/charts/DoughnutChart';
import { BarChart } from '@/components/charts/BarChart';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

export default function SuperAdminDashboard() {
    const [isLoading, setIsLoading] = useState(true);
    const [data, setData] = useState<{
        payrollTrend: any;
        departmentDistribution: any;
        employeeGrowth: any;
    } | null>(null);

    useEffect(() => {
        fetch('/api/analytics/super-admin')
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

    const payrollTrendData = data ? {
        labels: data.payrollTrend.labels,
        datasets: [
            {
                label: 'Payroll Expense (Rp)',
                data: data.payrollTrend.data,
                borderColor: 'rgb(16, 185, 129)', // Emerald 500
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true,
                tension: 0.4,
            }
        ]
    } : null;

    const departmentDistData = data ? {
        labels: data.departmentDistribution.labels,
        datasets: [
            {
                data: data.departmentDistribution.data,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)', // Blue
                    'rgba(16, 185, 129, 0.8)', // Emerald
                    'rgba(245, 158, 11, 0.8)', // Amber
                    'rgba(239, 68, 68, 0.8)',  // Red
                    'rgba(139, 92, 246, 0.8)', // Purple
                    'rgba(107, 114, 128, 0.8)' // Gray
                ],
                borderWidth: 0,
            }
        ]
    } : null;

    const employeeGrowthData = data ? {
        labels: data.employeeGrowth.labels,
        datasets: [
            {
                label: 'New Employees Joined',
                data: data.employeeGrowth.data,
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderRadius: 4,
            }
        ]
    } : null;

    return (
        <div className="flex w-full flex-1 flex-col gap-6 p-8">
            <Head title="Super Admin Dashboard" />
            
            <div>
                <h1 className="text-3xl font-bold tracking-tight text-foreground">Global Analytics Overview</h1>
                <p className="mt-2 text-muted-foreground">Executive dashboard for company-wide metrics and trends.</p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
                <Card className="col-span-1 md:col-span-2 lg:col-span-2">
                    <CardHeader>
                        <CardTitle>Monthly Total Payroll Trend</CardTitle>
                        <CardDescription>Payroll expense history over the last 6 periods.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <LineChart 
                            isLoading={isLoading} 
                            data={payrollTrendData} 
                            emptyTitle="No Payroll Data" 
                            emptyDescription="Wait until payroll is processed."
                        />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Department Salary Distribution</CardTitle>
                        <CardDescription>Budget allocation across departments for the latest period.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <DoughnutChart 
                            isLoading={isLoading} 
                            data={departmentDistData} 
                            emptyTitle="No Department Data"
                            height={250}
                        />
                    </CardContent>
                </Card>

                <Card className="col-span-1 md:col-span-2 lg:col-span-3">
                    <CardHeader>
                        <CardTitle>Employee Growth</CardTitle>
                        <CardDescription>Number of new employees joined per month.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <BarChart 
                            isLoading={isLoading} 
                            data={employeeGrowthData} 
                            emptyTitle="No Growth Data"
                        />
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}
