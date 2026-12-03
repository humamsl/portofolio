import { useEffect, useRef, useState } from "react";

export default function CountUp({
  to,
  from = 0,
  direction = "up",
  delay = 0,
  duration = 2,
  className = "",
  startWhen = true,
  separator = "",
  onStart,
  onEnd,
}) {
  const ref = useRef(null);
  const [displayValue, setDisplayValue] = useState(direction === "down" ? to : from);

  useEffect(() => {
    if (startWhen) {
      if (typeof onStart === "function") onStart();

      const timeoutId = setTimeout(() => {
        const startTime = Date.now();
        const endValue = direction === "down" ? from : to;
        
        const animate = () => {
          const now = Date.now();
          const elapsed = (now - startTime) / 1000; // in seconds
          const progress = Math.min(elapsed / duration, 1);
          
          // Easing function (ease-out)
          const easeOut = 1 - Math.pow(1 - progress, 3);
          
          const currentValue = direction === "down" 
            ? to + (from - to) * easeOut
            : from + (to - from) * easeOut;
          
          setDisplayValue(Math.round(currentValue));
          
          if (progress < 1) {
            requestAnimationFrame(animate);
          } else {
            if (typeof onEnd === "function") onEnd();
          }
        };
        
        requestAnimationFrame(animate);
      }, delay * 1000);

      return () => clearTimeout(timeoutId);
    }
  }, [startWhen, direction, from, to, delay, duration, onStart, onEnd]);

  const formattedNumber = separator
    ? displayValue.toString().replace(/\B(?=(\d{3})+(?!\d))/g, separator)
    : displayValue;

  return <span className={className} ref={ref}>{formattedNumber}</span>;
}
