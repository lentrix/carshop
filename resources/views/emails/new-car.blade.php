<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Car Arrival</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" style="width: 100%; border-collapse: collapse; background-color: #f4f4f4;">
        <tr>
            <td style="padding: 20px 0;">
                <table role="presentation" style="width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 30px; text-align: center; border-radius: 8px 8px 0 0;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 32px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                                🚗 New Arrival!
                            </h1>
                            <p style="margin: 10px 0 0; color: #f0f0f0; font-size: 16px;">
                                Just Added to Our Showroom
                            </p>
                        </td>
                    </tr>

                    <!-- Car Image -->
                    <tr>
                        <td style="padding: 0;">
                            @if(isset($car->image_url))
                            <img src="{{ $car->image_url }}" alt="{{ $car->make }} {{ $car->model }}" style="width: 100%; height: 350px; object-fit: cover; display: block;">
                            @else
                            <div style="width: 100%; height: 350px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                                <span style="font-size: 80px; color: rgba(255,255,255,0.8);">🚗</span>
                            </div>
                            @endif
                        </td>
                    </tr>

                    <!-- Car Details -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="margin: 0 0 10px; color: #333333; font-size: 28px; font-weight: 700;">
                                {{ $car->year }} {{ $car->make }} {{ $car->model }}
                            </h2>

                            @if(isset($car->trim))
                            <p style="margin: 0 0 20px; color: #666666; font-size: 18px; font-style: italic;">
                                {{ $car->trim }}
                            </p>
                            @endif

                            <!-- Price Badge -->
                            <div style="background-color: #667eea; display: inline-block; padding: 12px 24px; border-radius: 25px; margin-bottom: 25px;">
                                <span style="color: #ffffff; font-size: 28px; font-weight: 700;">
                                    ${{ number_format($car->price, 0) }}
                                </span>
                            </div>

                            <!-- Specifications Grid -->
                            <table role="presentation" style="width: 100%; border-collapse: collapse; margin: 25px 0;">
                                <tr>
                                    <td style="width: 50%; padding: 15px; background-color: #f8f9fa; border-radius: 6px;">
                                        <div style="text-align: center;">
                                            <span style="font-size: 24px; display: block; margin-bottom: 5px;">📅</span>
                                            <strong style="color: #333333; font-size: 14px; display: block; margin-bottom: 3px;">Year</strong>
                                            <span style="color: #666666; font-size: 16px;">{{ $car->year }}</span>
                                        </div>
                                    </td>
                                    <td style="width: 50%; padding: 15px; background-color: #f8f9fa; border-radius: 6px;">
                                        <div style="text-align: center;">
                                            <span style="font-size: 24px; display: block; margin-bottom: 5px;">🎨</span>
                                            <strong style="color: #333333; font-size: 14px; display: block; margin-bottom: 3px;">Color</strong>
                                            <span style="color: #666666; font-size: 16px;">{{ $car->color ?? 'Various' }}</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="height: 15px;"></td>
                                </tr>
                                <tr>
                                    <td style="width: 50%; padding: 15px; background-color: #f8f9fa; border-radius: 6px;">
                                        <div style="text-align: center;">
                                            <span style="font-size: 24px; display: block; margin-bottom: 5px;">🛣️</span>
                                            <strong style="color: #333333; font-size: 14px; display: block; margin-bottom: 3px;">Mileage</strong>
                                            <span style="color: #666666; font-size: 16px;">{{ isset($car->mileage) ? number_format($car->mileage) . ' mi' : 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td style="width: 50%; padding: 15px; background-color: #f8f9fa; border-radius: 6px;">
                                        <div style="text-align: center;">
                                            <span style="font-size: 24px; display: block; margin-bottom: 5px;">⚙️</span>
                                            <strong style="color: #333333; font-size: 14px; display: block; margin-bottom: 3px;">Condition</strong>
                                            <span style="color: #666666; font-size: 16px;">{{ $car->condition ?? 'Excellent' }}</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            @if(isset($car->description))
                            <div style="margin: 25px 0; padding: 20px; background-color: #f8f9fa; border-left: 4px solid #667eea; border-radius: 4px;">
                                <p style="margin: 0; color: #555555; font-size: 15px; line-height: 1.6;">
                                    {{ $car->description }}
                                </p>
                            </div>
                            @endif

                            <!-- Call to Action -->
                            <table role="presentation" style="width: 100%; margin-top: 30px;">
                                <tr>
                                    <td style="text-align: center;">
                                        <a href="{{ url('/cars/' . $car->id) }}" style="display: inline-block; padding: 16px 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; text-decoration: none; font-size: 16px; font-weight: 700; border-radius: 30px; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);">
                                            View Full Details
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Additional Info -->
                            <p style="margin: 30px 0 0; padding-top: 20px; border-top: 1px solid #e0e0e0; color: #888888; font-size: 14px; text-align: center; line-height: 1.6;">
                                Don't miss out on this amazing vehicle! Visit our showroom or call us to schedule a test drive.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #2c3e50; padding: 30px; text-align: center; border-radius: 0 0 8px 8px;">
                            <p style="margin: 0 0 10px; color: #ffffff; font-size: 16px; font-weight: 600;">
                                CarShop - Your Trusted Car Dealer
                            </p>
                            <p style="margin: 0 0 15px; color: #bdc3c7; font-size: 14px;">
                                📞 (555) 123-4567 | 📧 info@carshop.com | 🌐 www.carshop.com
                            </p>
                            <p style="margin: 0; color: #95a5a6; font-size: 12px;">
                                You're receiving this email because you subscribed to our new arrivals notifications.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
