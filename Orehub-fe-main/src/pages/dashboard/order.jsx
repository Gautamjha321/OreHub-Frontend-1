import React, { useState } from 'react';
import { Flex, Layout, Table, Input, Select, Space } from 'antd';
import { FaEye  } from "react-icons/fa6";
import { SearchOutlined } from '@ant-design/icons';
import SiderMenu from '../../components/Sider_menu';

const { Option } = Select;

const order = () => {
    const originalData = [
        {
            key: '1',
            orderId: '59217',
            orderNumber: '5921742',
            status: 'New Order',
            item: '1000 Ton',
            customerName: 'Jindal',
            shippingService: 'Standard',
            trackingCode: '940010096113003101',
            statusIcon: <FaEye />
        },
        {
            key: '2',
            orderId: '59218',
            orderNumber: '5921743',
            status: 'Inproduction',
            item: '100 Ton',
            customerName: 'OCL',
            shippingService: 'Priority',
            trackingCode: '940010096113003102',
            statusIcon: <FaEye />
        },
        {
            key: '3',
            orderId: '59219',
            orderNumber: '5921744',
            status: 'Shipped',
            item: '40 Ton',
            customerName: 'Vedanta',
            shippingService: 'Express',
            trackingCode: '940010096113003103',
            statusIcon: <FaEye />
        },
        {
            key: '4',
            orderId: '59220',
            orderNumber: '5921745',
            status: 'Canceled',
            item: '300 Ton',
            customerName: 'SAIL',
            shippingService: 'Express',
            trackingCode: '940010096113003104',
            statusIcon: <FaEye />
        },
        {
            key: '5',
            orderId: '59221',
            orderNumber: '5921746',
            status: 'Rejected',
            item: '600 Ton',
            customerName: 'ODISHA Steel Limited',
            shippingService: 'Express',
            trackingCode: '940010096113003105',
            statusIcon: <FaEye />
        },
        {
            key: '6',
            orderId: '59222',
            orderNumber: '5921747',
            status: 'Draft',
            item: '800 Ton',
            customerName: 'Karnataka Mines',
            shippingService: 'Express',
            trackingCode: '940010096113003106',
            statusIcon: <FaEye />
        },
        {
            key: '7',
            orderId: '59223',
            orderNumber: '5921748',
            status: 'Draft',
            item: '50 Ton',
            customerName: 'Adani',
            shippingService: 'Priority',
            trackingCode: '940010096113003107',
            statusIcon: <FaEye />
        },
        {
            key: '8',
            orderId: '59224',
            orderNumber: '5921749',
            status: 'Draft',
            item: '70 Ton',
            customerName: 'Reliance Power',
            shippingService: 'Priority',
            trackingCode: '940010096113003108',
            statusIcon: <FaEye />
        },
        {
            key: '9',
            orderId: '59225',
            orderNumber: '5921750',
            status: 'New Order',
            item: '60 Ton',
            customerName: 'JSW Steel',
            shippingService: 'Standard',
            trackingCode: '940010096113003109',
            statusIcon: <FaEye />
        },
        {
            key: '10',
            orderId: '59226',
            orderNumber: '5921751',
            status: 'Inproduction',
            item: '20 Ton',
            customerName: 'Tata Steel',
            shippingService: 'Express',
            trackingCode: '940010096113003110',
            statusIcon: <FaEye />
        },
        {
            key: '11',
            orderId: '59227',
            orderNumber: '5921752',
            status: 'Shipped',
            item: '90 Ton',
            customerName: 'NMDC',
            shippingService: 'Priority',
            trackingCode: '940010096113003111',
            statusIcon: <FaEye />
        },
        {
            key: '12',
            orderId: '59228',
            orderNumber: '5921753',
            status: 'Canceled',
            item: '15 Ton',
            customerName: 'Essar Steel',
            shippingService: 'Standard',
            trackingCode: '940010096113003112',
            statusIcon: <FaEye />
        },
        {
            key: '13',
            orderId: '59229',
            orderNumber: '5921754',
            status: 'Rejected',
            item: '80 Ton',
            customerName: 'Steel Authority of India',
            shippingService: 'Express',
            trackingCode: '940010096113003113',
            statusIcon: <FaEye />
        },
        {
            key: '14',
            orderId: '59230',
            orderNumber: '5921755',
            status: 'Draft',
            item: '120 Ton',
            customerName: 'Bhushan Steel',
            shippingService: 'Priority',
            trackingCode: '940010096113003114',
            statusIcon: <FaEye />
        },
        {
            key: '15',
            orderId: '59231',
            orderNumber: '5921756',
            status: 'Draft',
            item: '95 Ton',
            customerName: 'L&T',
            shippingService: 'Priority',
            trackingCode: '940010096113003115',
            statusIcon: <FaEye />
        },
    ]

    const [searchField, setSearchField] = useState('orderId');
    const [searchTerm, setSearchTerm] = useState('');
    const [statusFilter, setStatusFilter] = useState('all');

    const filteredData = originalData.filter((item) => {
        const matchSearch = searchTerm
            ? item[searchField]?.toString().toLowerCase().includes(searchTerm.toLowerCase())
            : true;

        const matchStatus =
            statusFilter === 'all' ? true : item.status.toLowerCase() === statusFilter;

        return matchSearch && matchStatus;
    });

    const columns = [
        { title: 'Order ID', dataIndex: 'orderId', key: 'orderId', width: 80 },
        { title: 'Order Number', dataIndex: 'orderNumber', key: 'orderNumber', width: 120 },
        {
            title: 'Status',
            dataIndex: 'status',
            key: 'status',
            width: 120,
            render: (text) => {
                let style = {};
                if (text === 'New Order') style = { backgroundColor: '#000cb9', color: '#FFF', padding: '4px 8px', borderRadius: '5px' };
                if (text === 'Inproduction') style = { backgroundColor: '#ffeeba', color: '#856404', padding: '4px 8px', borderRadius: '5px' };
                if (text === 'Shipped') style = { backgroundColor: '#d4edda', color: '#155724', padding: '4px 8px', borderRadius: '5px' };
                if (text === 'Canceled') style = { backgroundColor: '#f8d7da', color: '#721c24', padding: '4px 8px', borderRadius: '5px' };
                if (text === 'Rejected') style = { backgroundColor: '#f5c6cb', color: '#721c24', padding: '4px 8px', borderRadius: '5px' };
                if (text === 'Draft') style = { backgroundColor: '#e2e3e5', color: '#383d41', padding: '4px 8px', borderRadius: '5px' };
                return <span style={style}>{text}</span>;
            },
        },
        { title: 'Item', dataIndex: 'item', key: 'item', width: 100 },
        { title: 'Customer Name', dataIndex: 'customerName', key: 'customerName', width: 150 },
        {
            title: 'Shipping Service',
            dataIndex: 'shippingService',
            key: 'shippingService',
            width: 100,
            render: (text) => {
                let color = {};
                if (text === 'Standard') color = { color: '#6c757d' };
                if (text === 'Priority') color = { color: '#007bff' };
                if (text === 'Express') color = { color: '#28a745' };
                return <span style={color}>{text}</span>;
            },
        },
        { title: 'Tracking Code', dataIndex: 'trackingCode', key: 'trackingCode', width: 150 },
        {
            title: 'Status',
            dataIndex: 'statusIcon',
            key: 'statusIcon',
            width: 60,
            render: (text) => <span style={{ color: '#28a745', fontWeight: 'bold' }}>{text}</span>,
        },
    ];

    return (
        <Layout style={{ minHeight: '100vh' }}>
            <SiderMenu>
                <div className="sub--conrent">
                    <Flex justify="space-between" align="center">
                        <div>
                            <h5>Welcome, Name</h5>
                            <p>Tue, 07 June 2025</p>
                        </div>
                    </Flex>
                    <div className="main--content">
                        <Space wrap size="middle">
                            <Input
                                addonBefore={
                                    <Select
                                        defaultValue="orderId"
                                        style={{ width: 110 }}
                                        onChange={(value) => setSearchField(value)}
                                    >
                                        <Option value="orderId">Order ID</Option>
                                        <Option value="customerName">Customer</Option>
                                    </Select>
                                }
                                suffix={<SearchOutlined />}
                                placeholder="Search"
                                style={{ width: 250 }}
                                onChange={(e) => setSearchTerm(e.target.value)}
                            />

                            <Select
                                defaultValue="all"
                                style={{ width: 150 }}
                                onChange={(value) => setStatusFilter(value)}
                            >
                                <Option value="all">All</Option>
                                <Option value="new order">New Order</Option>
                                <Option value="inproduction">Inproduction</Option>
                                <Option value="shipped">Shipped</Option>
                                <Option value="canceled">Canceled</Option>
                                <Option value="rejected">Rejected</Option>
                                <Option value="draft">Draft</Option>
                            </Select>
                        </Space>

                        <Table
                            columns={columns}
                            dataSource={filteredData}
                            pagination={{ pageSize: 10 }}
                            style={{ marginTop: '20px' }}
                            scroll={{ x: 'max-content' }}
                        />
                    </div>
                </div>
            </SiderMenu>
        </Layout>
    );
};

export default order;
