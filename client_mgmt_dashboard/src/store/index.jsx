import { configureStore } from "@reduxjs/toolkit";
import rootReducer from "./rootReducer";

export const store = () => {
    return configureStore ({
        reducer: rootReducer
    }); 
}