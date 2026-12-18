export default function Badge({ text, color = 'blue' }) {
    const colorMap = {
      blue: 'bg-blue-100 text-blue-800',
      green: 'bg-green-100 text-green-800',
      red: 'bg-red-100 text-red-800',
      pink: 'bg-pink-100 text-pink-800',
      black: 'bg-black-100 text-black-800',
      yellow: 'bg-yellow-100 text-yellow-800',
      gray: 'bg-gray-100 text-gray-800',
    };
  
    return (
      <span className={`text-xs font-medium px-2.5 py-0.5 rounded ${colorMap[color] || colorMap.blue}`}>
        {text}
      </span>
    );
  }
  