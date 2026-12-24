<?php
namespace AstroValidation;
function f753($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
do {
do {
while (true) {
$t0 = ($l1 === 0);
if ($t0) { break 2; }
do {
$t1 = $l0; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2) { break 1; }
$t3 = (($l0 + 4) & 0xFFFFFFFF); if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 1);
if ($t5) { break 1; }
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l3 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l3 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f586(unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1], 1069428, 4);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l0 = 1;
$t11 = $l2 + 16; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ord($__hbM[$t11]);
if ($t12) { break 4; }
$t13 = $l2 + 20; if ($t13 + 4 > $__hbN) __oob($t13);
$l0 = unpack('V', $__hbM, $t13)[1];
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l1 = unpack('V', $__hbM, $t14)[1];
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = f586($l1, $l2, 1071300, 15);
$t17 = $t16;
if ($t17) { break 3; }
$t18 = f586($l1, $l2, 1071315, 15);
$t19 = $t18;
if ($t19) { break 3; }
$t20 = f586($l1, $l2, 1071330, 22);
$t21 = $t20;
if ($t21) { break 3; }
$t22 = f586($l1, $l2, 1071352, 22);
$t23 = $t22;
if ($t23) { break 3; }
$l0 = 0;
$t24 = f586($l1, $l2, 1071374, 24);
$t25 = $t24;
if ($t25) { break 4; }
$t26 = f586($l1, $l2, 1069850, 6);
$s0 = $t26 ^ 1;
return $s0;
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
} while (false);
return $l0;
}

function f754($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l5 < 104);
if ($t2) { break 1; }
$l5 = (($l5 + 4294967192) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l5 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 104);
$l5 = $t7;
$t8 = $l5;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
__copy($__hbM, ($l5 + 8) & 0xFFFFFFFF, $l3, 96);
return $l5;
}

function f755($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__hbG0 - 128) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1388(($l3 + 72) & 0xFFFFFFFF, $l0, $l1, $l2);
$t0 = $l3 + 72; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = $l3 + 76; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2) { break 1; }
$t3 = $l3 + 78; if ($t3 + 1 > $__hbN) __oob($t3);
$l5 = ord($__hbM[$t3]);
$t4 = $l3 + 77; if ($t4 + 1 > $__hbN) __oob($t4);
$l6 = ord($__hbM[$t4]);
$l7 = ($l4 + 8) & 0xFFFFFFFF;
f2577(($l3 + 64) & 0xFFFFFFFF, $l7);
$t5 = $l3 + 64; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l3 + 68; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 304; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 308; if ($t8 + 4 > $__hbN) __oob($t8);
f2784(($l3 + 56) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
$t9 = $l3 + 60; if ($t9 + 4 > $__hbN) __oob($t9);
$l8 = unpack('V', $__hbM, $t9)[1];
$t10 = $l3 + 56; if ($t10 + 4 > $__hbN) __oob($t10);
$l9 = unpack('V', $__hbM, $t10)[1];
do {
$t11 = $l0 + 352; if ($t11 + 4 > $__hbN) __oob($t11);
$l10 = unpack('V', $__hbM, $t11)[1];
$t12 = $l0 + 344; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l10 !== (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 1; }
f1329(($l0 + 344) & 0xFFFFFFFF);
} while (false);
$t14 = $l0 + 348; if ($t14 + 4 > $__hbN) __oob($t14);
$l11 = ((unpack('V', $__hbM, $t14)[1]) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t15 = $l11 + 4; $t16 = $l8; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l11; $t18 = $l9; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 352; $t20 = ($l10 + 1) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
do {
do {
$t21 = $l6 & 1;
if ($t21) { break 1; }
f1389(($l3 + 96) & 0xFFFFFFFF, $l0, $l2);
$t22 = $l0 + 221; $t23 = $l5; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = $l3 + 112; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l3 + 80; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l3 + 120; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l3 + 88; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
break 2;
} while (false);
f1390(($l3 + 96) & 0xFFFFFFFF, $l0, $l7, $l2);
$t30 = $l0 + 221; $t31 = $l5; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = $l0 + 288; if ($t32 + 4 > $__hbN) __oob($t32);
$l10 = unpack('V', $__hbM, $t32)[1];
f337($l0);
f337($l0);
f1391(($l3 + 80) & 0xFFFFFFFF, $l0, $l10, $l2);
} while (false);
do {
$t33 = $l0 + 352; if ($t33 + 4 > $__hbN) __oob($t33);
$l2 = unpack('V', $__hbM, $t33)[1];
$t34 = ($l2 === 0);
if ($t34) { break 1; }
$t35 = $l0 + 352; $t36 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
do {
$t37 = $l3 + 80; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = ((unpack('V', $__hbM, $t37)[1]) !== 1);
if ($t38) { break 1; }
$t39 = $l3 + 88; if ($t39 + 4 > $__hbN) __oob($t39);
$l1 = unpack('V', $__hbM, $t39)[1];
$t40 = $l3 + 84; if ($t40 + 4 > $__hbN) __oob($t40);
$l2 = unpack('V', $__hbM, $t40)[1];
f2577(($l3 + 16) & 0xFFFFFFFF, $l7);
$t41 = $l3 + 20; if ($t41 + 4 > $__hbN) __oob($t41);
$l4 = unpack('V', $__hbM, $t41)[1];
$t42 = $l3 + 16; if ($t42 + 4 > $__hbN) __oob($t42);
$l10 = unpack('V', $__hbM, $t42)[1];
f2577(($l3 + 8) & 0xFFFFFFFF, $l7);
$t43 = $l3 + 8; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l3 + 12; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l0 + 304; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = $l0 + 308; if ($t46 + 4 > $__hbN) __oob($t46);
f2784($l3, unpack('V', $__hbM, $t43)[1], unpack('V', $__hbM, $t44)[1], unpack('V', $__hbM, $t45)[1], unpack('V', $__hbM, $t46)[1]);
$t47 = $l3; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = $l3 + 4; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = f1348($l10, $l4, $l2, $l1, unpack('V', $__hbM, $t47)[1], unpack('V', $__hbM, $t48)[1]);
$t50 = f269($l0, $t49);
$l0 = $t50;
break 4;
} while (false);
$t51 = $l3 + 84; if ($t51 + 4 > $__hbN) __oob($t51);
$l2 = unpack('V', $__hbM, $t51)[1];
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t52 = f1349($l7, $l10);
$t53 = $t52;
if ($t53) { break 2; }
f2577(($l3 + 48) & 0xFFFFFFFF, $l7);
$t54 = $l3 + 52; if ($t54 + 4 > $__hbN) __oob($t54);
$l5 = unpack('V', $__hbM, $t54)[1];
$t55 = $l3 + 48; if ($t55 + 4 > $__hbN) __oob($t55);
$l6 = unpack('V', $__hbM, $t55)[1];
f2577(($l3 + 40) & 0xFFFFFFFF, $l10);
$t56 = $l3 + 44; if ($t56 + 4 > $__hbN) __oob($t56);
$l10 = unpack('V', $__hbM, $t56)[1];
$t57 = $l3 + 40; if ($t57 + 4 > $__hbN) __oob($t57);
$l8 = unpack('V', $__hbM, $t57)[1];
f2577(($l3 + 32) & 0xFFFFFFFF, $l7);
$t58 = $l3 + 32; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = $l3 + 36; if ($t59 + 4 > $__hbN) __oob($t59);
$t60 = $l0 + 304; if ($t60 + 4 > $__hbN) __oob($t60);
$t61 = $l0 + 308; if ($t61 + 4 > $__hbN) __oob($t61);
f2784(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__hbM, $t58)[1], unpack('V', $__hbM, $t59)[1], unpack('V', $__hbM, $t60)[1], unpack('V', $__hbM, $t61)[1]);
$t62 = $l3 + 24; if ($t62 + 4 > $__hbN) __oob($t62);
$t63 = $l3 + 28; if ($t63 + 4 > $__hbN) __oob($t63);
$t64 = f1348($l6, $l5, $l8, $l10, unpack('V', $__hbM, $t62)[1], unpack('V', $__hbM, $t63)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t64);
break 2;
} while (false);
$l2 = 0;
$t65 = $l3 + 104; $t66 = 0; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 96; $t68 = 4; if ($t67 + 8 > $__hbN) __oob($t67);
__st64($__hbM, $t67, $t68);
$t69 = $l0 + 544; if ($t69 + 4 > $__hbN) __oob($t69);
$t70 = $l3 + 108; $t71 = unpack('V', $__hbM, $t69)[1]; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = $l0 + 544; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = $l0 + 548; if ($t73 + 4 > $__hbN) __oob($t73);
$t74 = f405(unpack('V', $__hbM, $t72)[1], $l1, unpack('V', $__hbM, $t73)[1], $l4, ($l3 + 96) & 0xFFFFFFFF, $l2);
$l0 = $t74;
} while (false);
$__hbG0 = ($l3 + 128) & 0xFFFFFFFF;
return $l0;
}

function f756($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 < 20);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l6 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 20);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 16; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 12; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 8; $t14 = $l3; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l6 + 4; $t16 = $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l6; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
return $l6;
}

function f757($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
do {
$t0 = ($l4 < $l3);
if ($t0) { break 1; }
$t1 = ($l4 > $l2);
if ($t1) { break 1; }
do {
$t2 = ($l3 === $l2);
if ($t2) { break 1; }
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = (($l1 + $l3) & 0xFFFFFFFF); if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = (__s32((__s8_32(ord($__hbM[$t4])))) <= __s32(4294967231));
if ($t5) { break 3; }
} while (false);
$t6 = ($l4 === $l2);
if ($t6) { break 1; }
$t7 = (($l1 + $l4) & 0xFFFFFFFF); if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = (__s32((__s8_32(ord($__hbM[$t7])))) <= __s32(4294967231));
if ($t8) { break 2; }
} while (false);
$t9 = $l0 + 4; $t10 = ($l4 - $l3) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = ($l1 + $l3) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
f2984($l1, $l2, $l3, $l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
}

function f758($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$s0 = 4294967295;
return $s0;
} while (false);
do {
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$l2 = __s8_32(ord($__hbM[$t3]));
$t4 = (__s32($l2) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = f1265($l0);
$s0 = $t5;
return $s0;
} while (false);
$t6 = $l0 + 8; $t7 = ($l1 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
return $l2;
}

function f759($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
f2786(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f760($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f759(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = f529(($l0 + 48) & 0xFFFFFFFF);
$l4 = $t2;
$t3 = ($l4 === 4294967295);
if ($t3) { break 1; }
$t4 = f570($l4, $l3, $l2);
$l2 = $t4;
break 2;
} while (false);
$t5 = f517($l3, $l2);
$l2 = $t5;
} while (false);
f306(($l0 + 152) & 0xFFFFFFFF, $l2);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f761($l0, $l1) {
$t0 = f762($l1);
f763($l0, $l1, $t0);
}

function f762($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 206; $t1 = 0; if ($t0 + 2 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255);
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
while (true) {
do {
$t3 = $l0 + 56; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = ((($l1 - $l2) & 0xFFFFFFFF) > 1);
if ($t4) { break 1; }
$t5 = f770($l0);
$s0 = $t5;
return $s0;
} while (false);
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$l2 = ($l2 + ((int)(((ord($__hbM[$t6])) === 32)))) & 0xFFFFFFFF;
$t7 = $l0 + 56; $t8 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2; if ($t9 + 1 > $__hbN) __oob($t9);
$l3 = ord($__hbM[$t9]);
$t10 = $l0 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 64; $t12 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = (($l3 << (2 & 31)) & 0xFFFFFFFF) + 1087360; if ($t13 + 4 > $__hbN) __oob($t13);
global $__hbT;
$t14 = ($__hbT[unpack('V', $__hbM, $t13)[1]])($l0);
$l2 = $t14;
$t15 = (($l2 & 255) === 2);
if ($t15) { continue 1; }
break;
}
return $l2;
}

function f763($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 72; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = ((unpack('P', $__hbM, $t0)[1]) & -256) | ($l2 & 255);
$t1 = $l1 + 72; $t2 = $l3; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l0 + 8; $t4 = $l3; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1 + 56; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 48; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1 + 64; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = (((((unpack('V', $__hbM, $t5)[1]) - (unpack('V', $__hbM, $t6)[1])) & 0xFFFFFFFF)) << (32 & 63)) | (unpack('V', $__hbM, $t7)[1]);
$t8 = $l1 + 64; $t9 = $l4; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l0; $t11 = $l4; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
f766(($l1 + 176) & 0xFFFFFFFF, $l4, $l3);
$t12 = $l1 + 72; $t13 = 0; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l1 + 64; $t15 = 0; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
}

function f764($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 72; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l1 + 64; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l2; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 56; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 28; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 206; if ($t9 + 2 > $__hbN) __oob($t9);
$t10 = $l2 + 36; $t11 = (ord($__hbM[$t9]) | (ord($__hbM[$t9 + 1]) << 8)); if ($t10 + 2 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l1 + 36; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l2 + 32; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 160; if ($t15 + 4 > $__hbN) __oob($t15);
$l3 = unpack('V', $__hbM, $t15)[1];
$t16 = $l2 + 20; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 16; $t19 = ($l3) ? 2147483649 : 2147483648; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
f761($l0, $l1);
f765($l1, $l2);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f765($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l1 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ((__s32($l2) < __s32(0))) ? ($l2 ^ 2147483648) : 2;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
f773(($l0 + 152) & 0xFFFFFFFF);
break 3;
} while (false);
$t2 = $l1 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
f774(($l0 + 152) & 0xFFFFFFFF, unpack('V', $__hbM, $t2)[1]);
break 2;
} while (false);
f545(($l0 + 152) & 0xFFFFFFFF);
$l2 = ($l1 + 16) & 0xFFFFFFFF;
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 160; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0 + 152; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
} while (false);
do {
$t9 = $l1 + 32; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = $l0 + 36; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l2 >= (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l0 + 36; $t13 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
$t14 = $l1 + 8; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l0 + 72; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l1; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l0 + 64; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l1 + 28; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l0 + 56; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 36; if ($t23 + 2 > $__hbN) __oob($t23);
$t24 = $l0 + 206; $t25 = (ord($__hbM[$t23]) | (ord($__hbM[$t23 + 1]) << 8)); if ($t24 + 2 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255);
}

function f766($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l0 + 32; $t1 = $l2; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
do {
$t2 = $l0 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l3 >= $l4);
if ($t4) { break 1; }
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l4 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = ((unpack('V', $__hbM, $t5)[1]) + $l3) & 0xFFFFFFFF;
$l6 = ($l1 & 0xFFFFFFFF);
do {
while (true) {
$t6 = ($l5 === 0);
if ($t6) { break 2; }
$t7 = $l3 + 8; $t8 = $l6; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 13; $t10 = 0; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l0 + 24; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$t13 = $l0 + 28; $t14 = 0; if ($t13 + 2 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255);
}

function f767($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = f621(($l1 + 48) & 0xFFFFFFFF);
$t1 = (($t0 & 16776961) === 2171649);
if ($t1) { break 1; }
$t2 = f762($l1);
f763($l0, $l1, $t2);
return;
} while (false);
$t3 = f768($l1);
$t4 = $l1 + 72; if ($t4 + 8 > $__hbN) __oob($t4);
$l2 = ((unpack('P', $__hbM, $t4)[1]) & -256) | 3;
$t5 = $l1 + 72; $t6 = $l2; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l0 + 8; $t8 = $l2; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l1 + 64; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l1 + 56; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l1 + 48; if ($t11 + 4 > $__hbN) __oob($t11);
$l3 = (unpack('V', $__hbM, $t9)[1]) | (((((unpack('V', $__hbM, $t10)[1]) - (unpack('V', $__hbM, $t11)[1])) & 0xFFFFFFFF)) << (32 & 63));
$t12 = $l1 + 64; $t13 = $l3; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l0; $t15 = $l3; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
f766(($l1 + 176) & 0xFFFFFFFF, $l3, $l2);
$t16 = $l1 + 72; $t17 = 0; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l1 + 64; $t19 = 0; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
}

function f768($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 56; $t2 = ((unpack('V', $__hbM, $t0)[1]) + 2) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$l1 = ($l0 + 48) & 0xFFFFFFFF;
do {
while (true) {
$t3 = f529($l1);
$l2 = $t3;
$t4 = ($l2 === 4294967295);
if ($t4) { break 2; }
$t5 = f2773($l2);
$t6 = $t5;
if ($t6) { break 2; }
$t7 = f514($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 3;
}

function f769($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 64; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 64; $t2 = 0; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l1 + 72; if ($t3 + 8 > $__hbN) __oob($t3);
$l4 = unpack('P', $__hbM, $t3)[1];
$t4 = $l1 + 72; $t5 = 0; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l0 + 8; $t7 = ($l4 & -256) | ($l2 & 255); if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l1 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1 + 48; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = $l3 | (((((unpack('V', $__hbM, $t8)[1]) - (unpack('V', $__hbM, $t9)[1])) & 0xFFFFFFFF)) << (32 & 63)); if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
}

function f770($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = ($l1 - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF;
$t2 = $l0 + 64; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l3 = 0;
do {
$t4 = $l0 + 52; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l1 === (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = (((ord($__hbM[$t6])) << (2 & 31)) & 0xFFFFFFFF) + 1087360; if ($t7 + 4 > $__hbN) __oob($t7);
global $__hbT;
$t8 = ($__hbT[unpack('V', $__hbM, $t7)[1]])($l0);
$l3 = $t8;
$t9 = (($l3 & 255) !== 2);
if ($t9) { break 1; }
$t10 = $l0 + 64; $t11 = ($l2 + 1) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$l3 = 0;
} while (false);
return $l3;
}

function f771($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 160; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1) { break 1; }
$l3 = 2147483648;
break 2;
} while (false);
f772(($l2 + 4) & 0xFFFFFFFF, ($l1 + 152) & 0xFFFFFFFF);
$t2 = $l2 + 8; if ($t2 + 8 > $__hbN) __oob($t2);
$l4 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
} while (false);
$t4 = $l0 + 20; $t5 = $l4; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l0 + 16; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 72; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l1 + 64; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l1 + 56; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l0 + 28; $t16 = unpack('V', $__hbM, $t14)[1]; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 206; if ($t17 + 2 > $__hbN) __oob($t17);
$t18 = $l0 + 36; $t19 = (ord($__hbM[$t17]) | (ord($__hbM[$t17 + 1]) << 8)); if ($t18 + 2 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255);
$t20 = $l1 + 36; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l0 + 32; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f772($l0, $l1) {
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
$l2 = ($__hbG0 - 144) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
f122($l2, $l4, 4, 4);
$l5 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l6 = ((($l2 + 8) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l7 = ((($l2 + 8) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l8 = ((($l2 + 8) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
$l9 = ((($l2 + 120) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l10 = ((($l2 + 8) & 0xFFFFFFFF) + 36) & 0xFFFFFFFF;
$l11 = ((($l2 + 8) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l12 = 0;
$t2 = $l2 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l13 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$l14 = unpack('V', $__hbM, $t3)[1];
$l15 = $l14;
do {
while (true) {
$t4 = ($l15 === 0);
if ($t4) { break 2; }
$t5 = ($l5 === $l12);
if ($t5) { break 2; }
$t6 = f1370();
$l16 = $t6;
$t7 = (($l3 + $l12) & 0xFFFFFFFF); if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
f1435(($l2 + 96) & 0xFFFFFFFF, $l1);
do {
do {
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) === 4294967295);
if ($t9) { break 1; }
f1449(($l2 + 108) & 0xFFFFFFFF, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t10 = $l2 + 108; $t11 = 4294967295; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
f1442($l11, ($l1 + 24) & 0xFFFFFFFF);
f1442($l10, ($l1 + 36) & 0xFFFFFFFF);
$t12 = $l1 + 84; if ($t12 + 1 > $__hbN) __oob($t12);
$l17 = ord($__hbM[$t12]);
f1442(($l2 + 120) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
f1442($l9, ($l1 + 60) & 0xFFFFFFFF);
f1442($l8, ($l1 + 72) & 0xFFFFFFFF);
$t13 = $l2 + 108; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l7; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 116; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l7 + 8; $t18 = unpack('V', $__hbM, $t16)[1]; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 120; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l6; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l2 + 128; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l6 + 8; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l2 + 136; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l6 + 16; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l2 + 92; $t29 = $l17; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$t30 = $l2 + 104; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l2 + 16; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 96; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l2 + 8; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
__copy($__hbM, $l16, ($l2 + 8) & 0xFFFFFFFF, 88);
$t36 = (($l13 + $l12) & 0xFFFFFFFF); $t37 = $l16; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = $l0 + 8; $t39 = $l4; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 4; $t41 = $l13; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = $l14; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$__hbG0 = ($l2 + 144) & 0xFFFFFFFF;
}

function f773($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l0 = unpack('V', $__hbM, $t3)[1];
do {
while (true) {
$t4 = ($l1 === 0);
if ($t4) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
f543($l0);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f774($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 < $l1);
if ($t1) { break 1; }
$t2 = $l0 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l2 = ($l2 - $l1) & 0xFFFFFFFF;
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = ((unpack('V', $__hbM, $t4)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
$t5 = ($l2 === 0);
if ($t5) { break 2; }
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
f543($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f775($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
f776(($l2 + 8) & 0xFFFFFFFF, $l1, unpack('P', $__hbM, $t0)[1], unpack('P', $__hbM, $t1)[1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f776($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
do {
do {
do {
$t0 = (($l3 & 65536) !== 0);
if ($t0) { break 1; }
$t1 = $l1 + 52; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 48; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$l6 = ((unpack('V', $__hbM, $t1)[1]) - $l5) & 0xFFFFFFFF;
$l7 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
$l1 = ($l2 & 0xFFFFFFFF);
$l8 = (($l3 & 0xFFFFFFFF)) & 255;
$t3 = ($l8 === 160);
if ($t3) { break 2; }
$t4 = ($l8 !== 166);
if ($t4) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$t5 = $l4 + 16; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$t7 = $l1 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ((unpack('V', $__hbM, $t7)[1]) === 0);
if ($t8) { break 1; }
$t9 = f2621(($l1 + 16) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
$l3 = $t9;
$t10 = $l4 + 20; $t11 = ($l4 + 16) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 28; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$l2 = __mul64(((__shru64($l3, 25)) & 127), 72340172838076673);
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l5 = unpack('V', $__hbM, $t14)[1];
$l7 = $l5 & (($l3 & 0xFFFFFFFF));
$t15 = $l4 + 24; $t16 = ($l4 + 20) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$l1 = unpack('V', $__hbM, $t17)[1];
$l8 = 0;
while (true) {
$t18 = (($l1 + $l7) & 0xFFFFFFFF); if ($t18 + 8 > $__hbN) __oob($t18);
$l9 = unpack('P', $__hbM, $t18)[1];
$l3 = $l9 ^ $l2;
$l3 = (($l3 ^ -1) & (__add64($l3, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
$t19 = ($l3 === 0);
if ($t19) { break 2; }
$l6 = ((((((__ctz64($l3)) & 0xFFFFFFFF)) >> (3 & 31)) + $l7) & 0xFFFFFFFF) & $l5;
$t20 = f433(($l4 + 24) & 0xFFFFFFFF, $l6);
$t21 = $t20;
if ($t21) { break 7; }
$l3 = (__add64($l3, -1)) & $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = (((int)(((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t22) { break 2; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l7 = (($l7 + $l8) & 0xFFFFFFFF) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2989(1090615, 22, 1070652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
} while (false);
f757(($l4 + 8) & 0xFFFFFFFF, $l5, $l6, $l1, $l7, 1070636);
$t23 = $l4 + 12; if ($t23 + 4 > $__hbN) __oob($t23);
$l1 = unpack('V', $__hbM, $t23)[1];
$t24 = $l4 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$l7 = unpack('V', $__hbM, $t24)[1];
break 2;
} while (false);
$l7 = ($l1 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t25 = (($l7 + 4294967292) & 0xFFFFFFFF); if ($t25 + 4 > $__hbN) __oob($t25);
$l1 = unpack('V', $__hbM, $t25)[1];
$t26 = (($l7 + 4294967288) & 0xFFFFFFFF); if ($t26 + 4 > $__hbN) __oob($t26);
$l7 = unpack('V', $__hbM, $t26)[1];
} while (false);
$t27 = $l0; $t28 = $l7; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f777($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
f778($l2, $l1, ord($__hbM[$t0]));
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 20; if ($t2 + 2 > $__hbN) __oob($t2);
$l4 = (ord($__hbM[$t2]) | (ord($__hbM[$t2 + 1]) << 8));
$t3 = $l2; if ($t3 + 8 > $__hbN) __oob($t3);
$l5 = unpack('P', $__hbM, $t3)[1];
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l1 + 296; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l1 + 288; $t8 = $l5; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l0 + 4; $t10 = $l4; if ($t9 + 2 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255);
$t11 = $l0; $t12 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f778($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 48; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$l6 = 4294967295;
do {
do {
do {
$t2 = (($l2 & 255) + 4294967155) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
f2953(1067337, 40, 1070388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 4294967294;
} while (false);
$t3 = $l1 + 64; $t4 = ((($l5 - $l4) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1260(($l3 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l3 + 12; if ($t6 + 2 > $__hbN) __oob($t6);
$l2 = (ord($__hbM[$t6]) | (ord($__hbM[$t6 + 1]) << 8));
f763($l0, $l1, 161);
$t7 = $l0 + 20; $t8 = $l2; if ($t7 + 2 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255);
$t9 = $l0 + 16; $t10 = $l6; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f779($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
global $__hbG0;
$l8 = 0;
$l8 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l8;
$t0 = $l8 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l8 + 4; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l8 + 16; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l8 + 12; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l8 + 32; $t9 = 14; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l8 + 24; $t11 = 14; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l8 + 28; $t13 = ($l8 + 12) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l8 + 20; $t15 = ($l8 + 4) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
f743(($l8 + 68) & 0xFFFFFFFF, 1062835, ($l8 + 20) & 0xFFFFFFFF);
$t16 = f2632(($l8 + 68) & 0xFFFFFFFF);
$l1 = $t16;
$t17 = $l8 + 24; $t18 = 14; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 20; $t20 = ($l8 + 4) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
f743(($l8 + 68) & 0xFFFFFFFF, 1062463, ($l8 + 20) & 0xFFFFFFFF);
f2780(($l8 + 20) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, $l4, $l5);
f393(($l8 + 44) & 0xFFFFFFFF, $l6, $l7, 1072169, 11);
$t21 = f440($l1, ($l8 + 20) & 0xFFFFFFFF);
$l1 = $t21;
$__hbG0 = ($l8 + 80) & 0xFFFFFFFF;
return $l1;
}

function f780($l0, $l1) {
f781($l0, $l1);
f782($l0);
}

function f781($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (($l1 & 255) === (ord($__hbM[$t0])));
if ($t1) { break 1; }
f792($l0, $l1);
} while (false);
}

function f782($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 292; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 548; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
f747($l1, $l0);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$l2 = unpack('P', $__hbM, $t3)[1];
$t4 = $l1 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l0 + 296; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l0 + 288; $t8 = $l2; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f783($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 312; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1) { break 1; }
$l2 = 1;
do {
do {
do {
do {
$t2 = $l0 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$l3 = ord($__hbM[$t2]);
$t3 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t3 === 0) { break 5; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 2; } elseif ($t3 === 4) { break 4; } else { break 1; }
} while (false);
$t4 = ($l3 + 4294967161) & 0xFFFFFFFF;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 2; } else { break 1; }
} while (false);
$l2 = 0;
break 3;
} while (false);
f784($l1, $l0, 3);
$t5 = $l1; if ($t5 + 8 > $__hbN) __oob($t5);
$l4 = unpack('P', $__hbM, $t5)[1];
$t6 = $l1 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0 + 296; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l0 + 288; $t10 = $l4; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
break 2;
} while (false);
f784($l1, $l0, 2);
$t11 = $l1; if ($t11 + 8 > $__hbN) __oob($t11);
$l4 = unpack('P', $__hbM, $t11)[1];
$t12 = $l1 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 296; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0 + 288; $t16 = $l4; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f784($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 64; $t3 = ((unpack('V', $__hbM, $t0)[1]) - (($l2 + (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f1248(($l1 + 48) & 0xFFFFFFFF, ($l2 + 4294967295) & 0xFFFFFFFF);
f769($l0, $l1, 107);
}

function f785($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 312; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1) { break 1; }
$l2 = 1;
do {
do {
do {
$t2 = $l0 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$l3 = ord($__hbM[$t2]);
$t3 = ($l3 + 4294967159) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 3; } else { break 2; }
} while (false);
f786($l1, $l0, 2);
$t4 = $l1; if ($t4 + 8 > $__hbN) __oob($t4);
$l4 = unpack('P', $__hbM, $t4)[1];
$t5 = $l1 + 8; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0 + 296; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0 + 288; $t9 = $l4; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
break 3;
} while (false);
$t10 = ($l3 === 130);
if ($t10) { break 2; }
$l2 = 0;
break 2;
} while (false);
f786($l1, $l0, 3);
$t11 = $l1; if ($t11 + 8 > $__hbN) __oob($t11);
$l4 = unpack('P', $__hbM, $t11)[1];
$t12 = $l1 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 296; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0 + 288; $t16 = $l4; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f786($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 64; $t3 = ((unpack('V', $__hbM, $t0)[1]) - (($l2 + (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f1248(($l1 + 48) & 0xFFFFFFFF, ($l2 + 4294967295) & 0xFFFFFFFF);
f769($l0, $l1, 130);
}

function f787($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 312; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1) { break 1; }
$t2 = $l0 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$l2 = ord($__hbM[$t2]);
$t3 = ($l2 !== 130);
if ($t3) { break 1; }
f788($l1, $l0);
$t4 = $l1; if ($t4 + 8 > $__hbN) __oob($t4);
$l3 = unpack('P', $__hbM, $t4)[1];
$t5 = $l1 + 8; if ($t5 + 8 > $__hbN) __oob($t5);
$l4 = unpack('P', $__hbM, $t5)[1];
$t6 = $l0 + 296; $t7 = $l4; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l0 + 288; $t9 = $l3; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$l2 = ($l4 & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f788($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 48; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 56; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 64; $t3 = (((unpack('V', $__hbM, $t0)[1]) ^ 4294967295) + (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f1254($l1);
f763($l0, $l1, $t4);
}

function f789($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
f790(($l2 + 8) & 0xFFFFFFFF, $l1, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f790($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = $l1 + 28; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 1; }
$t4 = f2621(($l1 + 32) & 0xFFFFFFFF, $l3);
$l7 = $t4;
$t5 = $l3 + 4; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 12; $t8 = ($l1 + 16) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l8 = __mul64(((__shru64($l7, 25)) & 127), 72340172838076673);
$t9 = $l1 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = unpack('V', $__hbM, $t9)[1];
$l2 = $l4 & (($l7 & 0xFFFFFFFF));
$t10 = $l3 + 8; $t11 = ($l3 + 4) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$l5 = 0;
while (true) {
$t13 = (($l1 + $l2) & 0xFFFFFFFF); if ($t13 + 8 > $__hbN) __oob($t13);
$l9 = unpack('P', $__hbM, $t13)[1];
$l7 = $l9 ^ $l8;
$l7 = (($l7 ^ -1) & (__add64($l7, -72340172838076673))) & -9187201950435737472;
do {
while (true) {
$t14 = ($l7 === 0);
if ($t14) { break 2; }
$l6 = ((((((__ctz64($l7)) & 0xFFFFFFFF)) >> (3 & 31)) + $l2) & 0xFFFFFFFF) & $l4;
$t15 = f433(($l3 + 8) & 0xFFFFFFFF, $l6);
$t16 = $t15;
if ($t16) { break 5; }
$l7 = (__add64($l7, -1)) & $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = (((int)(((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t17) { break 2; }
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l2 = (($l2 + $l5) & 0xFFFFFFFF) & $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2989(1090615, 22, 1070804);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = (((($l1 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF); if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f791($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
do {
do {
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$l0 = (($l2 & 0xFFFFFFFF)) & 255;
$t1 = ($l0 + 4294967164) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = ($l0 === 0);
if ($t2) { break 2; }
} while (false);
$l1 = ((__shru64(($l2 & 256), 8)) & 0xFFFFFFFF);
} while (false);
return $l1;
}

function f792($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f295(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l0 + 296; if ($t0 + 4 > $__hbN) __oob($t0);
f295($l2, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 288; if ($t5 + 8 > $__hbN) __oob($t5);
$l3 = unpack('P', $__hbM, $t5)[1];
$t6 = f793(unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
f267($l0, $t6);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f793($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 16; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 24; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 20; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 40; $t9 = 14; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6 + 32; $t11 = 14; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l6 + 36; $t13 = ($l6 + 20) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l6 + 28; $t15 = ($l6 + 12) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
f743(($l6 + 52) & 0xFFFFFFFF, 1062835, ($l6 + 28) & 0xFFFFFFFF);
$t16 = f2632(($l6 + 52) & 0xFFFFFFFF);
$l1 = $t16;
$t17 = $l6 + 32; $t18 = 14; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l6 + 28; $t20 = ($l6 + 12) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
f743(($l6 + 52) & 0xFFFFFFFF, 1062463, ($l6 + 28) & 0xFFFFFFFF);
f2779(($l6 + 28) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF, $l4, $l5);
$t21 = f437($l1, ($l6 + 28) & 0xFFFFFFFF);
$l1 = $t21;
$__hbG0 = ($l6 + 64) & 0xFFFFFFFF;
return $l1;
}

function f794($l0, $l1, $l2) {
$t0 = f795($l1, $l2);
f306(($l0 + 320) & 0xFFFFFFFF, $t0);
}

function f795($l0, $l1) {
$t0 = f447(1072391, 41);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f796($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f797($l1, $l0);
$t0 = $l1; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$t1 = $l1 + 8; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = $l0 + 296; $t3 = unpack('P', $__hbM, $t1)[1]; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 288; $t5 = $l2; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f797($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 64; $t3 = ($l2 - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 60; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$l4 = $l2;
do {
while (true) {
do {
do {
do {
$t5 = ($l3 >= $l4);
if ($t5) { break 1; }
$t6 = $l1 + 52; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$l6 = 0;
do {
while (true) {
$l7 = ($l4 + $l6) & 0xFFFFFFFF;
$t7 = ($l7 === $l5);
if ($t7) { break 2; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t8 = $l7; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = (ord($__hbM[$t8])) + 1088640; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) === 0);
if ($t10) { continue 1; }
break;
}
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t11 = $l1 + 56; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 5;
} while (false);
$l8 = ($l4 + 32) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
$t13 = ($l6 === 32);
if ($t13) { break 3; }
$l7 = ($l4 + $l6) & 0xFFFFFFFF;
$l5 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l5;
$t14 = $l7; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = (ord($__hbM[$t14])) + 1088640; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t15])) === 0);
if ($t16) { continue 1; }
break;
}
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l6 = ($l4 + $l6) & 0xFFFFFFFF;
$t17 = $l1 + 56; $t18 = $l6; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = ($l6 !== $l2);
if ($t19) { break 3; }
$t20 = f514($l1);
break 3;
} while (false);
$l4 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f763($l0, $l1, 4);
}

function f798($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 220; $t1 = 1; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
f283($l0, $l1);
$t2 = $l0 + 220; $t3 = 0; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
}

function f799($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
f800($l1, $l0, unpack('V', $__hbM, $t0)[1]);
do {
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (((unpack('V', $__hbM, $t1)[1]) & 1) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 24; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0 + 296; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 16; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0 + 288; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
} while (false);
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
}

