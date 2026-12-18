import { usePage } from "@inertiajs/react";

export default function ApplicationLogo(props) {
    const setting = usePage().props.setting;    
    
    
    return (
        <img src={setting?.logo} alt="logo" width={40} />
    );
}
