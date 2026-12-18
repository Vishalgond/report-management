import Modal from "react-modal";
import { useForm } from "@inertiajs/react";
import { useEffect } from "react";
import InputLabel from "@/Components/InputLabel";
import TextInput from "@/Components/TextInput";
import SecondaryButton from "@/Components/SecondaryButton";
import InputError from "@/Components/InputError";
import TextareaInput from "@/Components/TextareaInput";
import PrimaryButton from "@/Components/PrimaryButton";
import { Transition } from "@headlessui/react";

Modal.setAppElement("#app");

export default function AddRequest({
    isOpen,
    onClose,
    request,
    type = "request",
    request_id = 0,
}) {
    const isEdit = !!request;

    const {
        data,
        setData,
        post,
        put,
        reset,
        errors,
        processing,
        recentlySuccessful,
    } = useForm({
        title: request?.title || "",
        short_description: request?.short_description || "",
        description: request?.description || "",
        images: [],
        request_id: request_id,
    });

    useEffect(() => {
        if (!isOpen) reset();
    }, [isOpen]);

    const handleSubmit = (e) => {
        e.preventDefault();
        const action = isEdit
            ? post(
                  route(
                      type === "progress"
                          ? "request.detail.update"
                          : "request.update",
                      request.id
                  ),
                  { onSuccess: onClose }
              )
            : post(
                  route(
                      type === "progress"
                          ? "request.detail.store"
                          : "request.store"
                  ),
                  { onSuccess: onClose }
              );
    };

    return (
        <Modal
            isOpen={isOpen}
            onRequestClose={onClose}
            contentLabel={type.toUpperCase() + " Form"}
            className="bg-white w-full max-w-[800px] mx-4 mt-2 p-6 rounded shadow overflow-y-auto max-h-[90vh]"
            overlayClassName="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-start"
        >
            <h2 className="text-xl font-bold mb-4">
                {isEdit ? "EDIT " : "ADD "} {type.toUpperCase()}
            </h2>

            <div className="">
                <form
                    onSubmit={handleSubmit}
                    className="space-y-4"
                    encType="multipart/form-data"
                >
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel htmlFor="title" value="Title" />

                            <TextInput
                                id="title"
                                className="mt-1 block w-full"
                                value={data.title}
                                onChange={(e) =>
                                    setData("title", e.target.value)
                                }
                                required
                                isFocused
                                autoComplete="title"
                            />

                            <InputError
                                className="mt-2"
                                message={errors.title}
                            />
                        </div>

                        <div>
                            <InputLabel htmlFor="images" value="Attachments" />

                            <TextInput
                                multiple
                                id="images"
                                type="file"
                                className="mt-1 border p-1 block w-full"
                                onChange={(e) =>
                                    setData("images", e.target.files)
                                }
                                autoComplete="username"
                            />

                            <InputError
                                className="mt-2"
                                message={errors.images}
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-1">
                        <div>
                            <InputLabel
                                htmlFor="short_description"
                                value="Short Description"
                            />

                            <TextareaInput
                                id="short_description"
                                name="short_description"
                                value={data.short_description}
                                className="mt-1 block w-full"
                                autoComplete="username"
                                isFocused={true}
                                onChange={(e) =>
                                    setData("short_description", e.target.value)
                                }
                            />

                            <InputError
                                className="mt-2"
                                message={errors.short_description}
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-1">
                        <div>
                            <InputLabel
                                htmlFor="description"
                                value="Description"
                            />

                            <TextareaInput
                                id="description"
                                name="description"
                                value={data.description}
                                className="mt-1 block w-full"
                                autoComplete="username"
                                isFocused={true}
                                onChange={(e) =>
                                    setData("description", e.target.value)
                                }
                            />

                            <InputError
                                className="mt-2"
                                message={errors.description}
                            />
                        </div>
                    </div>

                    <div className="flex justify-between items-center">
                        <div>
                            <SecondaryButton onClick={onClose}>
                                Cancel
                            </SecondaryButton>
                        </div>

                        <div>
                            <PrimaryButton disabled={processing}>
                                {isEdit ? "Update" : "Create"}
                            </PrimaryButton>

                            <Transition
                                show={recentlySuccessful}
                                enter="transition ease-in-out"
                                enterFrom="opacity-0"
                                leave="transition ease-in-out"
                                leaveTo="opacity-0"
                            >
                                <p className="text-sm text-gray-600">Saved.</p>
                            </Transition>
                        </div>
                    </div>
                </form>
            </div>
        </Modal>
    );
}
