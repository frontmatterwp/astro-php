<?php
namespace AstroValidation;
function f1148($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
f838(($l3 + 28) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = (((((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF)) & 255) === 18);
if ($t2) { break 1; }
f914(($l3 + 44) & 0xFFFFFFFF, $l1, 0, 0);
do {
$t3 = $l1 + 296; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 9);
if ($t4) { break 1; }
f257(($l3 + 16) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 20; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = $l3 + 16; if ($t6 + 1 > $__hbN) __oob($t6);
$l2 = ord($__hbM[$t6]);
break 3;
} while (false);
f1002(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l2, ($l3 + 44) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
$t7 = $l3 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$l2 = 34;
break 2;
} while (false);
$t8 = $l1 + 288; if ($t8 + 8 > $__hbN) __oob($t8);
f1058($l3, $l1, ((unpack('P', $__hbM, $t8)[1]) & 0xFFFFFFFF), ($l3 + 28) & 0xFFFFFFFF);
$t9 = $l3 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$t10 = $l3; if ($t10 + 1 > $__hbN) __oob($t10);
$l2 = ord($__hbM[$t10]);
} while (false);
$t11 = $l0 + 4; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l2; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$__hbG0 = ($l3 + 64) & 0xFFFFFFFF;
}

function f1149($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
$t1 = ($l1 + 4294967264) & 0xFFFFFFFF;
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 2; } else { break 1; }
} while (false);
$t2 = ($l1 + 4294967230) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } else { break 9; }
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (unpack('V', $__hbM, $t3)[1]) + 68; $t5 = 1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
return;
} while (false);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 8; if ($t7 + 1 > $__hbN) __oob($t7);
$l0 = ord($__hbM[$t7]);
$t8 = ($l0 === 11);
if ($t8) { break 3; }
do {
$t9 = ($l0 === 19);
if ($t9) { break 1; }
$t10 = ($l0 !== 64);
if ($t10) { break 8; }
} while (false);
$t11 = $l1 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = (unpack('V', $__hbM, $t11)[1]) + 68; $t13 = 1; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
return;
} while (false);
$t14 = $l0 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l0 = unpack('V', $__hbM, $t14)[1];
$t15 = $l0 + 8; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t15])) + 4294967264) & 0xFFFFFFFF;
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 4; } else { break 6; }
} while (false);
$t17 = $l0 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
$l0 = unpack('V', $__hbM, $t17)[1];
$t18 = $l0 + 28; if ($t18 + 1 > $__hbN) __oob($t18);
$t19 = f2563(ord($__hbM[$t18]));
$t20 = ($t19 === 0);
if ($t20) { break 5; }
$t21 = $l0 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$l1 = unpack('V', $__hbM, $t21)[1];
$t22 = ($l1 === 0);
if ($t22) { break 5; }
$t23 = $l0 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$l0 = ((($l1) ? (unpack('V', $__hbM, $t23)[1]) : 0) + 20) & 0xFFFFFFFF;
$t24 = $l0; if ($t24 + 1 > $__hbN) __oob($t24);
$t25 = ((ord($__hbM[$t24])) === 255);
if ($t25) { break 5; }
f909($l0);
return;
} while (false);
$t26 = $l1 + 12; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = (unpack('V', $__hbM, $t26)[1]) + 34; $t28 = 1; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
return;
} while (false);
$t29 = $l0 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = (unpack('V', $__hbM, $t29)[1]) + 28; if ($t30 + 1 > $__hbN) __oob($t30);
$t31 = f2563(ord($__hbM[$t30]));
$t32 = $t31;
if ($t32) { break 2; }
break 3;
} while (false);
$t33 = $l0 + 12; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = (unpack('V', $__hbM, $t33)[1]) + 68; $t35 = 1; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
return;
} while (false);
$t36 = $l0 + 12; if ($t36 + 4 > $__hbN) __oob($t36);
$l0 = unpack('V', $__hbM, $t36)[1];
$t37 = $l0 + 12; if ($t37 + 4 > $__hbN) __oob($t37);
$l1 = unpack('V', $__hbM, $t37)[1];
$t38 = ($l1 === 0);
if ($t38) { break 1; }
$t39 = $l0 + 8; if ($t39 + 4 > $__hbN) __oob($t39);
$l0 = ((($l1) ? (unpack('V', $__hbM, $t39)[1]) : 0) + 20) & 0xFFFFFFFF;
$t40 = $l0; if ($t40 + 1 > $__hbN) __oob($t40);
$t41 = ((ord($__hbM[$t40])) === 255);
if ($t41) { break 1; }
f909($l0);
return;
} while (false);
}

function f1150($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l2 = ($__hbG0 - 320) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 28; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 20; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 32; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 48; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 44; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 36; $t12 = 4; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$l4 = 0;
do {
$t13 = $l1 + 553; if ($t13 + 1 > $__hbN) __oob($t13);
$l3 = __s8_32(ord($__hbM[$t13]));
$l5 = (int)((__s32($l3) > __s32(4294967295)));
$t14 = $l5;
if ($t14) { break 1; }
$l4 = 0;
$t15 = $l1 + 540; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = f2791(unpack('V', $__hbM, $t15)[1]);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l4 = (int)((($l3 & 4) === 0));
} while (false);
$l6 = ($l1 + 224) & 0xFFFFFFFF;
$l7 = ((($l2 + 224) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l8 = ((($l2 + 144) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l9 = ((($l2 + 112) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l10 = ((($l2 + 224) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF;
$l11 = ((($l2 + 144) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l12 = 4;
$l13 = 0;
$l14 = 1;
while (true) {
do {
do {
do {
$t18 = $l1 + 296; if ($t18 + 1 > $__hbN) __oob($t18);
$l3 = ord($__hbM[$t18]);
$t19 = ($l3 < 2);
if ($t19) { break 1; }
$t20 = $l1 + 312; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = unpack('V', $__hbM, $t20)[1];
if ($t21) { break 1; }
$t22 = $l5 & ((int)(($l3 === 132)));
if ($t22) { break 1; }
do {
do {
do {
$t23 = (($l4 & 1) === 0);
if ($t23) { break 1; }
$t24 = $l1 + 536; if ($t24 + 1 > $__hbN) __oob($t24);
$t25 = ((ord($__hbM[$t24])) !== 1);
if ($t25) { break 2; }
$t26 = $l1 + 553; if ($t26 + 1 > $__hbN) __oob($t26);
$t27 = $l1 + 553; $t28 = (ord($__hbM[$t26])) | 4; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
} while (false);
$l4 = 0;
$l15 = 4294967295;
break 2;
} while (false);
$t29 = $l1 + 284; $t30 = 0; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$t31 = $l2 + 40; if ($t31 + 4 > $__hbN) __oob($t31);
$l16 = unpack('V', $__hbM, $t31)[1];
f346(($l2 + 224) & 0xFFFFFFFF, $l1);
$t32 = $l2 + 232; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l11 + 8; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l2 + 224; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l11; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = $l2 + 240; if ($t38 + 4 > $__hbN) __oob($t38);
$l15 = unpack('V', $__hbM, $t38)[1];
__copy($__hbM, ($l2 + 52) & 0xFFFFFFFF, $l10, 60);
$t39 = $l2 + 144; if ($t39 + 8 > $__hbN) __oob($t39);
$t40 = $l2 + 112; $t41 = unpack('P', $__hbM, $t39)[1]; if ($t40 + 8 > $__hbN) __oob($t40);
__st64($__hbM, $t40, $t41);
$t42 = $l2 + 152; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l2 + 120; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l2 + 160; if ($t45 + 8 > $__hbN) __oob($t45);
$t46 = $l2 + 128; $t47 = unpack('P', $__hbM, $t45)[1]; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = $l2 + 168; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = $l2 + 136; $t50 = unpack('V', $__hbM, $t48)[1]; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$l4 = 1;
} while (false);
f285(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t51 = $l2 + 12; if ($t51 + 4 > $__hbN) __oob($t51);
$l3 = unpack('V', $__hbM, $t51)[1];
$t52 = $l2 + 8; if ($t52 + 1 > $__hbN) __oob($t52);
$l17 = ord($__hbM[$t52]);
do {
$t53 = ($l15 === 4294967295);
if ($t53) { break 1; }
$t54 = $l2 + 160; $t55 = $l15; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l9 + 8; if ($t56 + 8 > $__hbN) __oob($t56);
$t57 = $l2 + 152; $t58 = unpack('P', $__hbM, $t56)[1]; if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
$t59 = $l9; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l2 + 144; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
__copy($__hbM, $l8, ($l2 + 52) & 0xFFFFFFFF, 60);
do {
$t62 = $l1 + 284; if ($t62 + 1 > $__hbN) __oob($t62);
$t63 = ord($__hbM[$t62]);
if ($t63) { break 1; }
f376(($l2 + 144) & 0xFFFFFFFF);
break 2;
} while (false);
__copy($__hbM, $l7, ($l2 + 144) & 0xFFFFFFFF, 80);
do {
$t64 = $l1 + 232; if ($t64 + 4 > $__hbN) __oob($t64);
$l15 = unpack('V', $__hbM, $t64)[1];
$t65 = $l1 + 224; if ($t65 + 4 > $__hbN) __oob($t65);
$t66 = ($l15 !== (unpack('V', $__hbM, $t65)[1]));
if ($t66) { break 1; }
f1151($l6);
} while (false);
$t67 = $l1 + 228; if ($t67 + 4 > $__hbN) __oob($t67);
$l18 = ((unpack('V', $__hbM, $t67)[1]) + (__mul32($l15, 96))) & 0xFFFFFFFF;
$t68 = $l18; $t69 = $l16; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
__copy($__hbM, ($l18 + 4) & 0xFFFFFFFF, ($l2 + 224) & 0xFFFFFFFF, 92);
$t70 = $l1 + 232; $t71 = ($l15 + 1) & 0xFFFFFFFF; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = (($l14 & ((int)((($l17 & 255) === 6)))) === 0);
if ($t72) { break 3; }
$t73 = $l3 + 8; if ($t73 + 1 > $__hbN) __oob($t73);
$t74 = ((ord($__hbM[$t73])) !== 5);
if ($t74) { break 3; }
$t75 = $l3; if ($t75 + 4 > $__hbN) __oob($t75);
$l15 = unpack('V', $__hbM, $t75)[1];
$t76 = $l3 + 12; if ($t76 + 4 > $__hbN) __oob($t76);
$l14 = unpack('V', $__hbM, $t76)[1];
$t77 = $l14; if ($t77 + 4 > $__hbN) __oob($t77);
$t78 = ($l15 !== (unpack('V', $__hbM, $t77)[1]));
if ($t78) { break 3; }
$t79 = $l1 + 304; if ($t79 + 4 > $__hbN) __oob($t79);
$t80 = $l1 + 308; if ($t80 + 4 > $__hbN) __oob($t80);
$t81 = $l14 + 4; if ($t81 + 4 > $__hbN) __oob($t81);
f757($l2, unpack('V', $__hbM, $t79)[1], unpack('V', $__hbM, $t80)[1], ($l15 + 1) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t81)[1]) + 4294967295) & 0xFFFFFFFF, 1069456);
$t82 = $l2 + 4; if ($t82 + 4 > $__hbN) __oob($t82);
$l17 = unpack('V', $__hbM, $t82)[1];
$t83 = $l2; if ($t83 + 4 > $__hbN) __oob($t83);
$l15 = unpack('V', $__hbM, $t83)[1];
$t84 = $l3 + 4; if ($t84 + 4 > $__hbN) __oob($t84);
$l14 = unpack('V', $__hbM, $t84)[1];
$t85 = $l3; if ($t85 + 4 > $__hbN) __oob($t85);
$l18 = unpack('V', $__hbM, $t85)[1];
$t86 = $l3 + 12; if ($t86 + 4 > $__hbN) __oob($t86);
f1152(($l2 + 224) & 0xFFFFFFFF, unpack('V', $__hbM, $t86)[1]);
do {
$t87 = $l2 + 28; if ($t87 + 4 > $__hbN) __oob($t87);
$t88 = ($l13 !== (unpack('V', $__hbM, $t87)[1]));
if ($t88) { break 1; }
$t89 = f1153(($l2 + 20) & 0xFFFFFFFF, $l13, 1);
$t90 = (($t89 & 255) !== 2);
if ($t90) { break 3; }
$t91 = $l2 + 20; if ($t91 + 4 > $__hbN) __oob($t91);
$l12 = unpack('V', $__hbM, $t91)[1];
$t92 = $l2 + 24; if ($t92 + 4 > $__hbN) __oob($t92);
$l13 = unpack('V', $__hbM, $t92)[1];
} while (false);
$l3 = ($l12 + (__mul32($l13, 52))) & 0xFFFFFFFF;
$t93 = $l3 + 4; $t94 = $l14; if ($t93 + 4 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255); $__hbM[$t93 + 1] = chr(($t94 >> 8) & 255); $__hbM[$t93 + 2] = chr(($t94 >> 16) & 255); $__hbM[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3; $t96 = $l18; if ($t95 + 4 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255); $__hbM[$t95 + 1] = chr(($t96 >> 8) & 255); $__hbM[$t95 + 2] = chr(($t96 >> 16) & 255); $__hbM[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 224; if ($t97 + 8 > $__hbN) __oob($t97);
$t98 = $l3 + 8; $t99 = unpack('P', $__hbM, $t97)[1]; if ($t98 + 8 > $__hbN) __oob($t98);
__st64($__hbM, $t98, $t99);
$t100 = $l2 + 232; if ($t100 + 8 > $__hbN) __oob($t100);
$t101 = $l3 + 16; $t102 = unpack('P', $__hbM, $t100)[1]; if ($t101 + 8 > $__hbN) __oob($t101);
__st64($__hbM, $t101, $t102);
$t103 = $l2 + 240; if ($t103 + 8 > $__hbN) __oob($t103);
$t104 = $l3 + 24; $t105 = unpack('P', $__hbM, $t103)[1]; if ($t104 + 8 > $__hbN) __oob($t104);
__st64($__hbM, $t104, $t105);
$t106 = $l2 + 248; if ($t106 + 8 > $__hbN) __oob($t106);
$t107 = $l3 + 32; $t108 = unpack('P', $__hbM, $t106)[1]; if ($t107 + 8 > $__hbN) __oob($t107);
__st64($__hbM, $t107, $t108);
$t109 = $l3 + 48; $t110 = 4294967295; if ($t109 + 4 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255); $__hbM[$t109 + 1] = chr(($t110 >> 8) & 255); $__hbM[$t109 + 2] = chr(($t110 >> 16) & 255); $__hbM[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l3 + 44; $t112 = $l17; if ($t111 + 4 > $__hbN) __oob($t111);
$__hbM[$t111] = chr($t112 & 255); $__hbM[$t111 + 1] = chr(($t112 >> 8) & 255); $__hbM[$t111 + 2] = chr(($t112 >> 16) & 255); $__hbM[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 40; $t114 = $l15; if ($t113 + 4 > $__hbN) __oob($t113);
$__hbM[$t113] = chr($t114 & 255); $__hbM[$t113 + 1] = chr(($t114 >> 8) & 255); $__hbM[$t113 + 2] = chr(($t114 >> 16) & 255); $__hbM[$t113 + 3] = chr(($t114 >> 24) & 255);
$l14 = 1;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t115 = $l2 + 24; $t116 = $l13; if ($t115 + 4 > $__hbN) __oob($t115);
$__hbM[$t115] = chr($t116 & 255); $__hbM[$t115 + 1] = chr(($t116 >> 8) & 255); $__hbM[$t115 + 2] = chr(($t116 >> 16) & 255); $__hbM[$t115 + 3] = chr(($t116 >> 24) & 255);
continue 4;
} while (false);
$t117 = $l2 + 28; if ($t117 + 8 > $__hbN) __oob($t117);
$t118 = $l0 + 8; $t119 = unpack('P', $__hbM, $t117)[1]; if ($t118 + 8 > $__hbN) __oob($t118);
__st64($__hbM, $t118, $t119);
$t120 = $l2 + 20; if ($t120 + 8 > $__hbN) __oob($t120);
$t121 = $l0; $t122 = unpack('P', $__hbM, $t120)[1]; if ($t121 + 8 > $__hbN) __oob($t121);
__st64($__hbM, $t121, $t122);
$t123 = $l2 + 36; if ($t123 + 8 > $__hbN) __oob($t123);
$t124 = $l0 + 16; $t125 = unpack('P', $__hbM, $t123)[1]; if ($t124 + 8 > $__hbN) __oob($t124);
__st64($__hbM, $t124, $t125);
$t126 = $l2 + 44; if ($t126 + 8 > $__hbN) __oob($t126);
$t127 = $l0 + 24; $t128 = unpack('P', $__hbM, $t126)[1]; if ($t127 + 8 > $__hbN) __oob($t127);
__st64($__hbM, $t127, $t128);
$__hbG0 = ($l2 + 320) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f286(($l2 + 36) & 0xFFFFFFFF, $l17, $l3);
$l14 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1151($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 16, 96);
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l0, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f1152($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 28; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = $l0 + 28; $t2 = ord($__hbM[$t0]); if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l1 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 24; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 16; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 8; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l1; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l1 + 20; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 20; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
}

function f1153($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 41297762);
if ($t2) { break 1; }
$l3 = __mul32($l2, 52);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 52), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l1 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1154($l0, $l1) {
$t0 = f447(1082881, 74);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1082955, 41);
return $t2;
}

function f1155($l0, $l1) {
$t0 = f447(1083306, 80);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1082955, 41);
return $t2;
}

function f1156($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 1;
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 5; } elseif ($t1 === 3) { break 2; } else { break 1; }
} while (false);
$t2 = ($l3 === 27);
if ($t2) { break 5; }
$t3 = ($l3 !== 49);
if ($t3) { break 4; }
f346($l1, $l0);
f337($l0);
$t4 = $l0 + 296; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 27);
if ($t5) { break 2; }
break 3;
} while (false);
f346($l1, $l0);
f337($l0);
$t6 = $l0 + 296; if ($t6 + 1 > $__hbN) __oob($t6);
$l3 = ord($__hbM[$t6]);
$t7 = ($l3 === 102);
if ($t7) { break 1; }
$t8 = ($l3 === 133);
if ($t8) { break 1; }
$t9 = f1193($l0);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
do {
$t11 = $l0 + 296; if ($t11 + 1 > $__hbN) __oob($t11);
$l3 = ((ord($__hbM[$t11])) + 4294967197) & 0xFFFFFFFF;
$t12 = ($l3 > 27);
if ($t12) { break 1; }
$t13 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 134217747;
if ($t13) { break 2; }
} while (false);
$t14 = f334($l0, 133);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
$t16 = $l0 + 296; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = ((ord($__hbM[$t16])) !== 148);
if ($t17) { break 2; }
} while (false);
f348($l0, $l1);
break 3;
} while (false);
f348($l0, $l1);
} while (false);
$l2 = 0;
} while (false);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f1157($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f420(($l2 + 8) & 0xFFFFFFFF, $l1, 119);
$t0 = $l2 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1158($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = f334($l1, 49);
$l4 = $t1;
$t2 = f334($l1, 27);
$l5 = $t2;
f977(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 553; if ($t4 + 1 > $__hbN) __oob($t4);
$l7 = ord($__hbM[$t4]);
$t5 = $l1 + 553; $t6 = $l7 & 223; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
f980(($l2 + 28) & 0xFFFFFFFF, $l1, 3, 3);
$t7 = $l1 + 553; $t8 = $l7; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$t9 = $l2 + 56; if ($t9 + 4 > $__hbN) __oob($t9);
$l7 = unpack('V', $__hbM, $t9)[1];
$t10 = $l1 + 288; if ($t10 + 4 > $__hbN) __oob($t10);
$l8 = unpack('V', $__hbM, $t10)[1];
f1167(($l2 + 8) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 76; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 60; $t14 = $l8; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l2 + 72; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 8; if ($t18 + 1 > $__hbN) __oob($t18);
$t19 = $l2 + 68; $t20 = ord($__hbM[$t18]); if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 548; if ($t21 + 4 > $__hbN) __oob($t21);
$l8 = unpack('V', $__hbM, $t21)[1];
$t22 = $l2 + 64; $t23 = $l8; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
do {
do {
do {
$t24 = $l5;
if ($t24) { break 1; }
$t25 = $l1 + 544; if ($t25 + 4 > $__hbN) __oob($t25);
$l5 = unpack('V', $__hbM, $t25)[1];
$t26 = f1200(($l2 + 28) & 0xFFFFFFFF, $l5);
$l9 = $t26;
$t27 = f1214(($l2 + 60) & 0xFFFFFFFF, $l5);
$l10 = $t27;
do {
do {
$t28 = $l5 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$l4 = unpack('V', $__hbM, $t28)[1];
$t29 = $l4 + 16; if ($t29 + 4 > $__hbN) __oob($t29);
$l1 = unpack('V', $__hbM, $t29)[1];
$t30 = ($l1 < 32);
if ($t30) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t31 = $l4; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = ($l1 < (unpack('V', $__hbM, $t31)[1]));
if ($t32) { break 1; }
$t33 = $l4 + 16; $t34 = $l1; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
break 2;
} while (false);
$t35 = f2853($l5, 4, 32);
$l1 = $t35;
$t36 = ($l1 === 0);
if ($t36) { break 3; }
} while (false);
$t37 = $l1 + 24; $t38 = 4294967295; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$t39 = $l1 + 20; $t40 = $l10; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 16; $t42 = $l7; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 12; $t44 = $l9; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l1 + 8; $t46 = $l6; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 4; $t48 = $l8; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1; $t50 = $l3; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$l3 = 17;
break 3;
} while (false);
do {
$t51 = $l2 + 28; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = ((unpack('V', $__hbM, $t51)[1]) === 0);
if ($t52) { break 1; }
$t53 = $l2 + 32; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l2 + 36; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = f1043(unpack('V', $__hbM, $t53)[1], unpack('V', $__hbM, $t54)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t55);
} while (false);
$t56 = $l1 + 544; if ($t56 + 4 > $__hbN) __oob($t56);
$l9 = unpack('V', $__hbM, $t56)[1];
$t57 = f1214(($l2 + 60) & 0xFFFFFFFF, $l9);
$l10 = $t57;
do {
do {
$t58 = $l9 + 8; if ($t58 + 4 > $__hbN) __oob($t58);
$l5 = unpack('V', $__hbM, $t58)[1];
$t59 = $l5 + 16; if ($t59 + 4 > $__hbN) __oob($t59);
$l1 = unpack('V', $__hbM, $t59)[1];
$t60 = ($l1 < 32);
if ($t60) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t61 = $l5; if ($t61 + 4 > $__hbN) __oob($t61);
$t62 = ($l1 < (unpack('V', $__hbM, $t61)[1]));
if ($t62) { break 1; }
$t63 = $l5 + 16; $t64 = $l1; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
break 2;
} while (false);
$t65 = f2853($l9, 4, 32);
$l1 = $t65;
$t66 = ($l1 === 0);
if ($t66) { break 2; }
} while (false);
$t67 = $l1 + 28; $t68 = $l4; if ($t67 + 1 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255);
$t69 = $l1 + 20; $t70 = 4294967295; if ($t69 + 8 > $__hbN) __oob($t69);
__st64($__hbM, $t69, $t70);
$t71 = $l1 + 16; $t72 = $l10; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 12; $t74 = $l7; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1 + 8; $t76 = $l6; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 4; $t78 = $l8; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l1; $t80 = $l3; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
$l3 = 16;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t81 = $l0 + 4; $t82 = $l1; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0; $t84 = $l3; if ($t83 + 1 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f1159($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 1;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t1) { break 1; }
do {
do {
$l5 = $l4 & 255;
$t2 = ($l5 + 4294967245) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 3; } elseif ($t2 === 7) { break 2; } elseif ($t2 === 8) { break 2; } elseif ($t2 === 9) { break 2; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 2; } elseif ($t2 === 12) { break 3; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 3; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 3; } elseif ($t2 === 17) { break 3; } elseif ($t2 === 18) { break 2; } elseif ($t2 === 19) { break 3; } elseif ($t2 === 20) { break 3; } elseif ($t2 === 21) { break 2; } elseif ($t2 === 22) { break 3; } elseif ($t2 === 23) { break 3; } elseif ($t2 === 24) { break 2; } elseif ($t2 === 25) { break 3; } elseif ($t2 === 26) { break 2; } elseif ($t2 === 27) { break 3; } elseif ($t2 === 28) { break 2; } elseif ($t2 === 29) { break 2; } elseif ($t2 === 30) { break 2; } elseif ($t2 === 31) { break 2; } elseif ($t2 === 32) { break 2; } elseif ($t2 === 33) { break 2; } elseif ($t2 === 34) { break 2; } elseif ($t2 === 35) { break 2; } elseif ($t2 === 36) { break 2; } elseif ($t2 === 37) { break 2; } elseif ($t2 === 38) { break 3; } elseif ($t2 === 39) { break 3; } elseif ($t2 === 40) { break 3; } elseif ($t2 === 41) { break 3; } else { break 1; }
} while (false);
do {
$l6 = ($l5 + 4294967290) & 0xFFFFFFFF;
$t3 = ($l6 > 30);
if ($t3) { break 1; }
$t4 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 1378091009;
if ($t4) { break 3; }
$t5 = ($l6 !== 16);
if ($t5) { break 1; }
$l3 = $l1 ^ 1;
break 3;
} while (false);
do {
do {
do {
do {
do {
do {
$t6 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t6 === 0) { break 8; } elseif ($t6 === 1) { break 8; } elseif ($t6 === 2) { break 8; } elseif ($t6 === 3) { break 2; } elseif ($t6 === 4) { break 7; } elseif ($t6 === 5) { break 3; } elseif ($t6 === 6) { break 7; } elseif ($t6 === 7) { break 7; } elseif ($t6 === 8) { break 7; } elseif ($t6 === 9) { break 7; } elseif ($t6 === 10) { break 7; } elseif ($t6 === 11) { break 7; } elseif ($t6 === 12) { break 8; } else { break 1; }
} while (false);
$l0 = ($l5 + 4294967153) & 0xFFFFFFFF;
$t7 = ($l0 > 20);
if ($t7) { break 5; }
$t8 = ((((1 << ($l0 & 31)) & 0xFFFFFFFF) & 1703937) === 0);
if ($t8) { break 5; }
break 7;
} while (false);
$t9 = $l1;
if ($t9) { break 2; }
$t10 = f365($l0);
$l3 = $t10;
break 6;
} while (false);
$t11 = ($l1 === 0);
if ($t11) { break 2; }
} while (false);
$l3 = 0;
break 4;
} while (false);
f764($l2, $l0);
$t12 = $l2 + 8; if ($t12 + 1 > $__hbN) __oob($t12);
$l3 = (int)((((((ord($__hbM[$t12])) + 107) & 0xFFFFFFFF) & 255) < 11));
break 3;
} while (false);
$t13 = ($l5 === 102);
if ($t13) { break 2; }
$t14 = ($l5 === 126);
if ($t14) { break 2; }
} while (false);
$t15 = f877($l4);
$l3 = $t15;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}

function f1160($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
f337($l1);
$t1 = f1161($l1);
$l3 = $t1;
$t2 = $l1 + 548; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
do {
do {
$t3 = $l1 + 544; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l5 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = $l6 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l1 < 16);
if ($t6) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t7 = $l6; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ($l1 < (unpack('V', $__hbM, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l6 + 16; $t10 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l5, 4, 16);
$l1 = $t11;
$t12 = $l1;
if ($t12) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 12; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 8; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 4; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 20; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f1161($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f891(($l1 + 20) & 0xFFFFFFFF, $l0);
f377(($l1 + 8) & 0xFFFFFFFF, $l0);
$t1 = $l0 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
do {
do {
$t4 = $l0 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l5 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l6 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l0 < 60);
if ($t7) { break 1; }
$l0 = (($l0 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t8 = $l6; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ($l0 < (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l6 + 16; $t11 = $l0; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$t12 = f2853($l5, 4, 60);
$l0 = $t12;
$t13 = $l0;
if ($t13) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l0 + 4; $t15 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l7; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 20; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l1 + 28; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l0 + 16; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l1 + 36; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l1 + 44; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l0 + 32; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 58; $t31 = 0; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = $l0 + 56; $t33 = 0; if ($t32 + 2 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255);
$t34 = $l0 + 48; $t35 = -4294967296; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l0 + 44; $t37 = 255; if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
$l6 = (int)((($l4 & 255) === 254));
$t38 = $l0 + 40; $t39 = ($l6) ? 0 : $l3; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 36; $t41 = ($l6) ? 4294967295 : $l4; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$__hbG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1162($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f283($l1, 108);
$t1 = $l2; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 12; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = ($l7 & 0xFFFFFFFF);
f301(($l2 + 24) & 0xFFFFFFFF, $l1, 131, 100, $l3, ((__shru64($l7, 32)) & 0xFFFFFFFF), $l2, ($l2 + 12) & 0xFFFFFFFF);
f283($l1, 131);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$t8 = $l6 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 < 28);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t10 = $l6; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l1 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l6 + 16; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l5, 4, 28);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l1 + 4; $t17 = $l4; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 24; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l1 + 8; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l2 + 32; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l1 + 16; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l1 + 24; $t27 = 4294967295; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 4; $t29 = $l1; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0; $t31 = 27; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f1163($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
f337($l1);
do {
do {
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 24);
if ($t2) { break 1; }
f1164(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 0;
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 297; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (ord($__hbM[$t5])) & 1;
if ($t6) { break 2; }
$t7 = f1001($l1);
$l3 = $t7;
break 2;
} while (false);
$l4 = 3;
$l3 = 0;
$t8 = f1165($l1);
$l5 = $t8;
} while (false);
$t9 = $l1 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
$l6 = unpack('V', $__hbM, $t9)[1];
do {
do {
do {
$t10 = $l1 + 544; if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
$t11 = $l7 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l8 = unpack('V', $__hbM, $t11)[1];
$t12 = $l8 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l1 < 24);
if ($t13) { break 1; }
$l1 = (($l1 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t14 = $l8; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l1 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l8 + 16; $t17 = $l1; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = f2853($l7, 4, 24);
$l1 = $t18;
$t19 = ($l1 === 0);
if ($t19) { break 2; }
} while (false);
$t20 = $l1 + 20; $t21 = 4294967295; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 16; $t23 = $l3; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 12; $t25 = $l5; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 8; $t27 = $l4; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$t28 = $l1 + 4; $t29 = $l6; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1; $t31 = $l9; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 4; $t33 = $l1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 31; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1164($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 31);
if ($t2) { break 1; }
f864(($l2 + 8) & 0xFFFFFFFF, $l1);
$l4 = 0;
$t3 = $l1 + 544; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f410(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], ($l2 + 16) & 0xFFFFFFFF);
$l5 = $t6;
break 2;
} while (false);
f337($l1);
$l4 = 2;
$t7 = $l1 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l1 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f819(unpack('V', $__hbM, $t7)[1], $l3, unpack('V', $__hbM, $t8)[1]);
$l5 = $t9;
} while (false);
do {
$t10 = $l1 + 296; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) !== 101);
if ($t11) { break 1; }
f1171($l2, $l1, $l3, $l4, $l5);
$t12 = $l2 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
$t13 = $l2; if ($t13 + 1 > $__hbN) __oob($t13);
$l4 = ord($__hbM[$t13]);
} while (false);
$t14 = $l0; $t15 = $l4; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1165($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l1 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
f283($l0, 24);
f283($l0, 110);
do {
do {
$t1 = $l0 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 160);
if ($t2) { break 1; }
f323(($l1 + 16) & 0xFFFFFFFF, $l0);
$t3 = $l1 + 20; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 60; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 16; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = $l1 + 56; $t8 = ord($__hbM[$t6]); if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
f2577(($l1 + 8) & 0xFFFFFFFF, ($l1 + 56) & 0xFFFFFFFF);
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = $l0 + 288; if ($t10 + 8 > $__hbN) __oob($t10);
$l10 = unpack('P', $__hbM, $t10)[1];
$t11 = $l1 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$l3 = unpack('V', $__hbM, $t11)[1];
$t12 = $l2;
$l2 = (int)(($l3 > $l2));
$l4 = ($l2) ? $t12 : (($l10 & 0xFFFFFFFF));
$l2 = ($l2) ? $l3 : (((__shru64($l10, 32)) & 0xFFFFFFFF));
$t13 = f1189($l4, $l2);
f306(($l0 + 320) & 0xFFFFFFFF, $t13);
$t14 = $l1 + 52; $t15 = 0; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l1 + 48; $t17 = 4294967295; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 40; $t19 = 0; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 32; $t21 = 1; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l1 + 28; $t23 = $l2; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 24; $t25 = $l4; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
break 2;
} while (false);
f380(($l1 + 24) & 0xFFFFFFFF, $l0);
} while (false);
$l3 = 0;
$l4 = 0;
do {
$t26 = f334($l0, 100);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = f1190($l0);
$l4 = $t28;
} while (false);
f283($l0, 133);
$l5 = 2;
do {
$t29 = f334($l0, 101);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
f1191($l1, $l0);
$t31 = $l1; if ($t31 + 1 > $__hbN) __oob($t31);
$l5 = ord($__hbM[$t31]);
$t32 = $l1 + 4; if ($t32 + 4 > $__hbN) __oob($t32);
$l3 = unpack('V', $__hbM, $t32)[1];
} while (false);
$t33 = f1192($l0);
$l6 = $t33;
$t34 = $l0 + 548; if ($t34 + 4 > $__hbN) __oob($t34);
$l7 = unpack('V', $__hbM, $t34)[1];
do {
do {
$t35 = $l0 + 544; if ($t35 + 4 > $__hbN) __oob($t35);
$l8 = unpack('V', $__hbM, $t35)[1];
$t36 = $l8 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$l2 = unpack('V', $__hbM, $t36)[1];
$t37 = $l2 + 16; if ($t37 + 4 > $__hbN) __oob($t37);
$l0 = unpack('V', $__hbM, $t37)[1];
$t38 = ($l0 < 60);
if ($t38) { break 1; }
$l0 = (($l0 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t39 = $l2; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = ($l0 < (unpack('V', $__hbM, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l2 + 16; $t42 = $l0; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
$t43 = f2853($l8, 4, 60);
$l0 = $t43;
$t44 = $l0;
if ($t44) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = $l0 + 4; $t46 = $l7; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = $l9; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1 + 24; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l1 + 32; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l0 + 16; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l1 + 40; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l0 + 24; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l1 + 48; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l0 + 32; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$t61 = $l0 + 56; $t62 = 4294967295; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 52; $t64 = $l6; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 48; $t66 = $l3; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 44; $t68 = $l5; if ($t67 + 1 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255);
$t69 = $l0 + 40; $t70 = $l4; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
$__hbG0 = ($l1 + 64) & 0xFFFFFFFF;
return $l0;
}

function f1166($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f283($l1, 109);
do {
do {
$t1 = f334($l1, 65);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l4 = 0;
break 2;
} while (false);
do {
$t3 = f334($l1, 123);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = f334($l1, 65);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l4 = 1;
break 2;
} while (false);
do {
$t7 = f334($l1, 112);
$t8 = $t7;
if ($t8) { break 1; }
$l4 = 255;
break 2;
} while (false);
$t9 = f334($l1, 65);
$l4 = ($t9) ? 2 : 4294967295;
} while (false);
f283($l1, 108);
$l5 = 255;
do {
do {
$t10 = $l1 + 296; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = (((((ord($__hbM[$t10])) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t11) { break 1; }
f260(($l2 + 24) & 0xFFFFFFFF, $l1);
$t12 = $l2 + 28; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l2 + 24; if ($t13 + 1 > $__hbN) __oob($t13);
$l6 = ord($__hbM[$t13]);
break 2;
} while (false);
f891(($l2 + 36) & 0xFFFFFFFF, $l1);
f283($l1, 25);
f323(($l2 + 16) & 0xFFFFFFFF, $l1);
$l7 = 0;
$t14 = $l2 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
$l8 = unpack('V', $__hbM, $t14)[1];
$t15 = $l2 + 16; if ($t15 + 1 > $__hbN) __oob($t15);
$l9 = ord($__hbM[$t15]);
do {
$t16 = f334($l1, 50);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t18 = $l2 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$l7 = unpack('V', $__hbM, $t18)[1];
$t19 = $l2 + 8; if ($t19 + 1 > $__hbN) __oob($t19);
$l5 = ord($__hbM[$t19]);
} while (false);
f283($l1, 131);
$l10 = 255;
$l6 = 255;
do {
do {
do {
do {
$t20 = $l1 + 296; if ($t20 + 1 > $__hbN) __oob($t20);
$l11 = ord($__hbM[$t20]);
$t21 = ($l11 + 4294967173) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 4; } elseif ($t21 === 2) { break 4; } elseif ($t21 === 3) { break 3; } else { break 1; }
} while (false);
$l6 = 255;
$t22 = ($l11 !== 112);
if ($t22) { break 3; }
f337($l1);
f283($l1, 126);
$l6 = 2;
break 3;
} while (false);
f337($l1);
f283($l1, 126);
$l6 = 1;
break 2;
} while (false);
f337($l1);
$l6 = 0;
} while (false);
do {
$t23 = f334($l1, 99);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
f323($l2, $l1);
$t25 = $l2 + 4; if ($t25 + 4 > $__hbN) __oob($t25);
$l12 = unpack('V', $__hbM, $t25)[1];
$t26 = $l2; if ($t26 + 1 > $__hbN) __oob($t26);
$l10 = ord($__hbM[$t26]);
} while (false);
f352($l1, 134);
f283($l1, 132);
$t27 = $l1 + 548; if ($t27 + 4 > $__hbN) __oob($t27);
$l13 = unpack('V', $__hbM, $t27)[1];
do {
do {
$t28 = $l1 + 544; if ($t28 + 4 > $__hbN) __oob($t28);
$l14 = unpack('V', $__hbM, $t28)[1];
$t29 = $l14 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l11 = unpack('V', $__hbM, $t29)[1];
$t30 = $l11 + 16; if ($t30 + 4 > $__hbN) __oob($t30);
$l1 = unpack('V', $__hbM, $t30)[1];
$t31 = ($l1 < 72);
if ($t31) { break 1; }
$l1 = (($l1 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t32 = $l11; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = ($l1 < (unpack('V', $__hbM, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l11 + 16; $t35 = $l1; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = f2853($l14, 4, 72);
$l1 = $t36;
$t37 = $l1;
if ($t37) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = $l1 + 4; $t39 = $l13; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1; $t41 = $l3; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 36; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l1 + 8; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l2 + 44; if ($t45 + 8 > $__hbN) __oob($t45);
$t46 = $l1 + 16; $t47 = unpack('P', $__hbM, $t45)[1]; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = $l2 + 52; if ($t48 + 8 > $__hbN) __oob($t48);
$t49 = $l1 + 24; $t50 = unpack('P', $__hbM, $t48)[1]; if ($t49 + 8 > $__hbN) __oob($t49);
__st64($__hbM, $t49, $t50);
$t51 = $l2 + 60; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = $l1 + 32; $t53 = unpack('V', $__hbM, $t51)[1]; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 69; $t55 = $l4; if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$t56 = $l1 + 68; $t57 = $l6; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
$t58 = $l1 + 60; $t59 = 4294967295; if ($t58 + 8 > $__hbN) __oob($t58);
__st64($__hbM, $t58, $t59);
$t60 = $l1 + 56; $t61 = $l12; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 52; $t63 = $l10; if ($t62 + 1 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255);
$t64 = $l1 + 48; $t65 = $l7; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 44; $t67 = $l5; if ($t66 + 1 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255);
$t68 = $l1 + 40; $t69 = $l8; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 36; $t71 = $l9; if ($t70 + 1 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255);
$l6 = 23;
} while (false);
$t72 = $l0; $t73 = $l6; if ($t72 + 1 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255);
$t74 = $l0 + 4; $t75 = $l1; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f1167($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f337($l1);
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = $l1 + 553; $t2 = $l3 & 223; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
f1168(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 553; $t6 = $l3; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l0 + 4; $t8 = $l5; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l4; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1168($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (((((unpack('V', $__hbM, $t0)[1]) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t1) { break 1; }
f323(($l2 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 28; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 24; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
break 2;
} while (false);
$t4 = $l1 + 288; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
f383(($l2 + 44) & 0xFFFFFFFF, $l1);
f323(($l2 + 16) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 20; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 40; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 16; if ($t8 + 1 > $__hbN) __oob($t8);
$l4 = ord($__hbM[$t8]);
$t9 = $l2 + 36; $t10 = $l4; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l2 + 44; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) === 2);
if ($t12) { break 1; }
f2577(($l2 + 8) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF);
$t13 = $l2 + 76; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 72; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 68; $t18 = $l4; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l2 + 8; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l2 + 60; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l1 + 544; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l1 + 548; if ($t23 + 4 > $__hbN) __oob($t23);
f407($l2, unpack('V', $__hbM, $t22)[1], $l5, unpack('V', $__hbM, $t23)[1], ($l2 + 44) & 0xFFFFFFFF, 0, ($l2 + 60) & 0xFFFFFFFF);
$t24 = $l2 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$l3 = unpack('V', $__hbM, $t24)[1];
$l4 = 30;
} while (false);
$t25 = $l0 + 4; $t26 = $l3; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = $l4; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f1169($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
do {
do {
$t1 = $l0 + 553; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = (((ord($__hbM[$t1])) & 1) === 0);
if ($t2) { break 1; }
$l0 = 0;
$t3 = (($l1 & 255) === 25);
if ($t3) { break 2; }
} while (false);
$t4 = f927($l1);
$l0 = $t4;
} while (false);
return $l0;
}

