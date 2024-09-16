<template>
    <div class="mb-4 radioVal" :id="index + 'general_question11'" v-for="value in templates">
        <label class="col-md-12">
            <input type="hidden" :value="value.question" :name="'DT' + index + '[' + value.index + '][qs][q]'">
            <input type="hidden" v-model="value.freq" :name="`frequency[${index}][${value.index}]`">
            <input type="hidden" v-model="value.code" :name="`code[${index}][${value.index}]`">
            <input type="hidden" :name="'sq[' + value.id + ']['+ value.index +'][0]'" value="0">
            {{ value.question }}
        </label>
        <RenderTree :treeObj="value.treeObj" :lab="`DT${index}[${value.index}][qs]`" :val="'1'" :tree_key="index"
            :answarFormet="value.answarForamte" :seq="0" :tempid="value.id" :optionCount="value.optinsCount"
            :template="value.template" :seqindex="value.index"/>
    </div>
</template>
<script>
import { reactive, ref, onMounted, computed } from 'vue';
import axios from 'axios';
import RenderTree from './RenderTree.vue';
export default {
    props: {
        index: Number,
        tree: Object,
        id: Number,
        title: String,
        template: Object,
    },
    components: {
        RenderTree,
    },
    setup(props) {
        const templates = reactive([]);
        const question = ref('');
        const decisionTree = ref([]);
        const answarForamte = ref('');
        const optionArray = reactive([]);
        const optionlength = ref('');
        const saveedTemplate = ref('');
        const freq = ref('');
        const code = ref('');

        const RenderTrre = async () => {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0'); // Months are zero-indexed
            const day = String(now.getDate()).padStart(2, '0');
            const today = `${year}-${month}-${day}`;

            decisionTree.value = props.tree;
            const rq = props.rotational
            const counter = Object.keys(props.tree.question).length;
            Object.keys(props.tree.question).forEach((z) => {
                //for(var z = 1; z <= counter; z++){    
                const nextdate = rq.filter(q => q.template_id === props.id && q.question_code == decisionTree.value.question[z].qs.CD).map(q => q.next_date).join('');
                console.log("today date is: ", today);
                console.log("Next Date is: ", nextdate);
                if (today >= nextdate) {
                    question.value = decisionTree.value.question[z].qs.q;
                    optionArray.splice(0, optionArray.length);
                    answarForamte.value = decisionTree.value.question[z].qs.AF;

                    freq.value = decisionTree.value.question[z].qs.QF;
                    code.value = decisionTree.value.question[z].qs.CD;

                    if (decisionTree.value.question[z].qs.hasOwnProperty('opt')) {
                        const options = decisionTree.value.question[z].qs.opt;
                        const allKey = Object.keys(options);
                        optionlength.value = allKey;
                        var tobj = decisionTree.value.question[z].qs.opt;
                        for (var j = 1; j <= allKey.length; j++) {
                            optionArray.push(decisionTree.value.question[z].qs.opt[j].val);
                        }

                    } else {
                        var tobj = decisionTree.value.question[z];
                    }
                    //console.log(code.value);
                    const question_data = {
                        "question": question.value,
                        "answarForamte": answarForamte.value,
                        "response_content": optionArray,
                        "id": props.id,
                        "title": props.doc_title,
                        "treeObj": tobj,
                        "optinsCount": optionlength.value,
                        "template": props.template[z],
                        "index": z,
                        "freq": freq.value,
                        "code": code.value
                    };
                    templates.push(question_data);
                }
            });
        };

        onMounted(() => {
            RenderTrre()
        });

        return {
            RenderTrre,
            code,
            freq,
            templates,
            question,
            decisionTree,
            answarForamte,
            optionArray,
            optionlength,
        }
    }
};
</script>