import React from "react";

const DottedDivider = ({ text = "OR" }) => {
  return (
    <div className="flex items-center justify-center w-full">
      {/* Left dotted line */}
      <div className="flex-grow border-t border-dotted border-gray-400"></div>

      {/* Center text */}
      <span className="mx-4 text-gray-600 font-medium whitespace-nowrap uppercase text-lg">
        {text}
      </span>

      {/* Right dotted line */}
      <div className="flex-grow border-t border-dotted border-gray-400"></div>
    </div>
  );
};

export default DottedDivider;
