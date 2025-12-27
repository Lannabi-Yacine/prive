'use client';

import { useEffect, useState } from 'react';

interface CountdownTimerProps {
  targetDate: string;
  onExpire?: () => void;
  className?: string;
}

interface TimeLeft {
  days: number;
  hours: number;
  minutes: number;
  seconds: number;
  expired: boolean;
}

export default function CountdownTimer({
  targetDate,
  onExpire,
  className = '',
}: CountdownTimerProps) {
  const [timeLeft, setTimeLeft] = useState<TimeLeft>({
    days: 0,
    hours: 0,
    minutes: 0,
    seconds: 0,
    expired: false,
  });

  useEffect(() => {
    const calculateTimeLeft = (): TimeLeft => {
      const difference = new Date(targetDate).getTime() - new Date().getTime();

      if (difference <= 0) {
        return {
          days: 0,
          hours: 0,
          minutes: 0,
          seconds: 0,
          expired: true,
        };
      }

      return {
        days: Math.floor(difference / (1000 * 60 * 60 * 24)),
        hours: Math.floor((difference / (1000 * 60 * 60)) % 24),
        minutes: Math.floor((difference / 1000 / 60) % 60),
        seconds: Math.floor((difference / 1000) % 60),
        expired: false,
      };
    };

    const updateTimer = () => {
      const newTimeLeft = calculateTimeLeft();
      setTimeLeft(newTimeLeft);

      if (newTimeLeft.expired && onExpire) {
        onExpire();
      }
    };

    updateTimer();
    const interval = setInterval(updateTimer, 1000);

    return () => clearInterval(interval);
  }, [targetDate, onExpire]);

  if (timeLeft.expired) {
    return (
      <div className={`text-red-600 font-semibold ${className}`}>
        Sale Ended
      </div>
    );
  }

  return (
    <div className={`flex items-center gap-2 ${className}`}>
      {timeLeft.days > 0 && (
        <div className="flex flex-col items-center bg-gray-100 rounded-lg px-3 py-2">
          <span className="text-2xl font-bold text-gray-900">{timeLeft.days}</span>
          <span className="text-xs text-gray-600">Days</span>
        </div>
      )}
      <div className="flex flex-col items-center bg-gray-100 rounded-lg px-3 py-2">
        <span className="text-2xl font-bold text-gray-900">
          {String(timeLeft.hours).padStart(2, '0')}
        </span>
        <span className="text-xs text-gray-600">Hours</span>
      </div>
      <span className="text-xl font-bold text-gray-400">:</span>
      <div className="flex flex-col items-center bg-gray-100 rounded-lg px-3 py-2">
        <span className="text-2xl font-bold text-gray-900">
          {String(timeLeft.minutes).padStart(2, '0')}
        </span>
        <span className="text-xs text-gray-600">Mins</span>
      </div>
      <span className="text-xl font-bold text-gray-400">:</span>
      <div className="flex flex-col items-center bg-gray-100 rounded-lg px-3 py-2">
        <span className="text-2xl font-bold text-gray-900">
          {String(timeLeft.seconds).padStart(2, '0')}
        </span>
        <span className="text-xs text-gray-600">Secs</span>
      </div>
    </div>
  );
}
