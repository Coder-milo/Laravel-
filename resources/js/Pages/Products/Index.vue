<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import DialogModal from '@/Components/DialogModal.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import DangerButton from '@/Components/DangerButton.vue';

const props = defineProps({
    products: Array,
});

const confirmingProductDeletion = ref(false);
const productToDelete = ref(null);
const managingProduct = ref(false);
const editingProduct = ref(null);
const imagePreview = ref(null);

const form = useForm({
    name: '',
    description: '',
    price: '',
    image: null,
});

const deleteForm = useForm({});

const createProduct = () => {
    editingProduct.value = null;
    imagePreview.value = null;
    form.reset();
    managingProduct.value = true;
};

const editProduct = (product) => {
    editingProduct.value = product;
    form.name = product.name;
    form.description = product.description;
    form.price = product.price;
    form.image = null;
    imagePreview.value = product.image_url || null;
    managingProduct.value = true;
};

const handleImageChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const saveProduct = () => {
    if (editingProduct.value) {
        form.post(route('products.update', editingProduct.value), {
            preserveScroll: true,
            forceFormData: true,
            method: 'put',
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('products.store'), {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: () => closeModal(),
        });
    }
};

const confirmProductDeletion = (product) => {
    productToDelete.value = product;
    confirmingProductDeletion.value = true;
};

const deleteProduct = () => {
    deleteForm.delete(route('products.destroy', productToDelete.value), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
    });
};

const closeModal = () => {
    managingProduct.value = false;
    confirmingProductDeletion.value = false;
    imagePreview.value = null;
    form.reset();
    deleteForm.reset();
};
</script>

<template>
    <AppLayout title="Products">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Products
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <div class="flex justify-between mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Manage Products</h3>
                        <PrimaryButton @click="createProduct">
                            Add Product
                        </PrimaryButton>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th v-if="$page.props.auth.user.role === 'admin'" class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="product in products" :key="product.id">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <img
                                        v-if="product.image_url"
                                        :src="product.image_url"
                                        :alt="product.name"
                                        class="h-12 w-12 rounded-lg object-cover"
                                    />
                                    <div v-else class="h-12 w-12 rounded-lg bg-gray-100 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ product.name }}</td>
                                <td v-if="$page.props.auth.user.role === 'admin'" class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" :class="product.user_id === $page.props.auth.user.id ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'">
                                        {{ product.user ? product.user.name : 'Unknown' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">{{ product.description }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">${{ product.price }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button @click="editProduct(product)" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</button>
                                    <button @click="confirmProductDeletion(product)" class="text-red-600 hover:text-red-900">Delete</button>
                                </td>
                            </tr>
                            <tr v-if="products.length === 0">
                                <td :colspan="$page.props.auth.user.role === 'admin' ? 6 : 5" class="px-6 py-4 text-center text-gray-500">No products found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Product Modal -->
        <DialogModal :show="managingProduct" @close="closeModal">
            <template #title>
                {{ editingProduct ? 'Edit Product' : 'Add Product' }}
            </template>

            <template #content>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <InputLabel for="name" value="Name" />
                        <TextInput
                            id="name"
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            autofocus
                        />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="description" value="Description" />
                        <TextInput
                            id="description"
                            v-model="form.description"
                            type="text"
                            class="mt-1 block w-full"
                        />
                        <InputError :message="form.errors.description" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="price" value="Price" />
                        <TextInput
                            id="price"
                            v-model="form.price"
                            type="number"
                            step="0.01"
                            class="mt-1 block w-full"
                        />
                        <InputError :message="form.errors.price" class="mt-2" />
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <InputLabel for="image" value="Product Image (optional)" />
                        <div class="mt-1 flex items-center gap-4">
                            <div v-if="imagePreview" class="shrink-0">
                                <img :src="imagePreview" alt="Preview" class="h-20 w-20 rounded-lg object-cover" />
                            </div>
                            <div v-else class="h-20 w-20 rounded-lg bg-gray-100 flex items-center justify-center shrink-0">
                                <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <label class="cursor-pointer bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus-within:outline-none">
                                {{ imagePreview ? 'Change Image' : 'Upload Image' }}
                                <input id="image" type="file" accept="image/*" class="sr-only" @change="handleImageChange" />
                            </label>
                        </div>
                        <InputError :message="form.errors.image" class="mt-2" />
                    </div>
                </div>
            </template>

            <template #footer>
                <SecondaryButton @click="closeModal">
                    Cancel
                </SecondaryButton>

                <PrimaryButton
                    class="ml-3"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                    @click="saveProduct"
                >
                    {{ editingProduct ? 'Save' : 'Create' }}
                </PrimaryButton>
            </template>
        </DialogModal>

        <!-- Delete Confirmation Modal -->
        <DialogModal :show="confirmingProductDeletion" @close="closeModal">
            <template #title>
                Delete Product
            </template>

            <template #content>
                Are you sure you want to delete this product?
            </template>

            <template #footer>
                <SecondaryButton @click="closeModal">
                    Cancel
                </SecondaryButton>

                <DangerButton
                    class="ml-3"
                    :class="{ 'opacity-25': deleteForm.processing }"
                    :disabled="deleteForm.processing"
                    @click="deleteProduct"
                >
                    Delete Product
                </DangerButton>
            </template>
        </DialogModal>
    </AppLayout>
</template>
