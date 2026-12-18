import { usePage } from "@inertiajs/react";
import { useEffect } from "react";
import { toast } from "react-toastify";

const useToastifyHooks = () => {
    const { props } = usePage();    

    useEffect(() => {
        const toastData = props.toast;
        if (toastData?.message) {
            switch (toastData.type) {
                case "success":
                    toast.success(toastData.message);
                    break;
                case "error":
                    toast.error(toastData.message);
                    break;
                case "info":
                    toast.info(toastData.message);
                    break;
                case "warning":
                    toast.warn(toastData.message);
                    break;
                default:
                    toast(toastData.message);
            }
        }
    }, [props.toast]);

    return <></>;
};

export default useToastifyHooks;
