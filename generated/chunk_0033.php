<?php
namespace AstroValidation;
function f1170($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = unpack('P', $__hbM, $t0)[1];
f894(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t1 = $l2 + 24; if ($t1 + 1 > $__hbN) __oob($t1);
$l3 = ord($__hbM[$t1]);
$t2 = ($l3 > 5);
if ($t2) { break 1; }
$t3 = (45 >> ($l3 & 31)) & 1;
if ($t3) { break 2; }
} while (false);
f260(($l2 + 16) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 16; if ($t5 + 1 > $__hbN) __oob($t5);
$l3 = ord($__hbM[$t5]);
break 2;
} while (false);
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1 + 548; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l2 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
f817(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t6)[1], ($l4 & 0xFFFFFFFF), unpack('V', $__hbM, $t7)[1], ((__shru64(3298568503296, (((($l3 << (3 & 31)) & 0xFFFFFFFF)) & 248))) & 0xFFFFFFFF), unpack('V', $__hbM, $t8)[1]);
$l3 = 22;
$t9 = $l2 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
} while (false);
$t10 = $l0; $t11 = $l3; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1171($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
while (true) {
$t0 = f334($l1, 101);
$t1 = ($t0 === 0);
if ($t1) { break 2; }
f864(($l5 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 548; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
do {
do {
$t3 = $l1 + 544; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$t4 = $l7 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l8 = unpack('V', $__hbM, $t4)[1];
$t5 = $l8 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l9 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l9 < 44);
if ($t6) { break 1; }
$l9 = (($l9 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t7 = $l8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ($l9 < (unpack('V', $__hbM, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l8 + 16; $t10 = $l9; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l7, 4, 44);
$l9 = $t11;
$t12 = ($l9 === 0);
if ($t12) { break 4; }
} while (false);
$t13 = $l9 + 12; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l9 + 8; $t16 = $l3; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l9 + 4; $t18 = $l6; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l9; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l9 + 16; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l5 + 16; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l9 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l5 + 24; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l9 + 32; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l9 + 40; $t31 = 4294967295; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$l3 = 1;
$l4 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l0 + 4; $t33 = $l4; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = $l3; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1172($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l6 = unpack('P', $__hbM, $t0)[1];
f290($l2, $l1, 109, 132);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l5 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l1 < 28);
if ($t5) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t6 = $l5; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l1 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l5 + 16; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l4, 4, 28);
$l1 = $t10;
$t11 = $l1;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l1 + 4; $t13 = $l3; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l1 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2 + 8; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l1 + 16; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l1 + 24; $t23 = 4294967295; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 4; $t25 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = 28; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1173($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 72; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 64; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l3 + 56; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 48; $t7 = 4; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l1 + 544; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l3 + 76; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 60; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 288; if ($t13 + 8 > $__hbN) __oob($t13);
$l6 = unpack('P', $__hbM, $t13)[1];
do {
do {
do {
do {
$t14 = $l1 + 296; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = (((((unpack('P', $__hbM, $t14)[1]) & 0xFFFFFFFF)) & 255) + 4294967134) & 0xFFFFFFFF;
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 3; } else { break 1; }
} while (false);
f2957(1069096, 129, 1069472);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f879(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 48) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
f879(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 48) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
f323(($l3 + 8) & 0xFFFFFFFF, $l1);
$t16 = $l3 + 8; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = $l3 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
f286(($l3 + 64) & 0xFFFFFFFF, ord($__hbM[$t16]), unpack('V', $__hbM, $t17)[1]);
f803($l1);
while (true) {
$t18 = $l1 + 312; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = unpack('V', $__hbM, $t18)[1];
if ($t19) { break 2; }
do {
do {
do {
$t20 = $l1 + 296; if ($t20 + 1 > $__hbN) __oob($t20);
$l4 = ord($__hbM[$t20]);
$t21 = ($l4 + 4294967132) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 3; } else { break 1; }
} while (false);
do {
$t22 = ($l4 === 0);
if ($t22) { break 1; }
f323($l3, $l1);
$t23 = $l3; if ($t23 + 1 > $__hbN) __oob($t23);
$t24 = $l3 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
f286(($l3 + 64) & 0xFFFFFFFF, ord($__hbM[$t23]), unpack('V', $__hbM, $t24)[1]);
f803($l1);
continue 4;
} while (false);
f283($l1, 165);
break 4;
} while (false);
f879(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 48) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
f879(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 48) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
$t25 = $l1 + 548; if ($t25 + 4 > $__hbN) __oob($t25);
$l2 = unpack('V', $__hbM, $t25)[1];
do {
do {
do {
$t26 = $l1 + 544; if ($t26 + 4 > $__hbN) __oob($t26);
$l5 = unpack('V', $__hbM, $t26)[1];
$t27 = $l5 + 8; if ($t27 + 4 > $__hbN) __oob($t27);
$l4 = unpack('V', $__hbM, $t27)[1];
$t28 = $l4 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$l1 = unpack('V', $__hbM, $t28)[1];
$t29 = ($l1 < 44);
if ($t29) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t30 = $l4; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = ($l1 < (unpack('V', $__hbM, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l4 + 16; $t33 = $l1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
break 2;
} while (false);
$t34 = f2853($l5, 4, 44);
$l1 = $t34;
$t35 = ($l1 === 0);
if ($t35) { break 2; }
} while (false);
$t36 = $l1 + 4; $t37 = $l2; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1; $t39 = $l6; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l3 + 48; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l1 + 8; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l3 + 56; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l1 + 16; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l3 + 64; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l1 + 24; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l3 + 72; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l1 + 32; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l1 + 40; $t53 = 4294967295; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0 + 4; $t55 = $l1; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = 26; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
$__hbG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1174($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = (($l2 & 255) !== 35);
if ($t0) { break 1; }
do {
$t1 = $l3 + 20; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 1);
if ($t2) { break 1; }
$l2 = 35;
break 2;
} while (false);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l5 = ord($__hbM[$t4]);
$t5 = $l3 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
do {
do {
$t7 = $l1 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l3 < 20);
if ($t10) { break 1; }
$l3 = (($l3 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t11 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l3 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l2 + 16; $t14 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l1, 4, 20);
$l3 = $t15;
$t16 = ($l3 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l3 + 16; $t18 = 4294967295; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 12; $t20 = $l4; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 8; $t22 = $l5; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l3 + 4; $t24 = $l6; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3; $t26 = $l7; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$l2 = 64;
} while (false);
$t27 = $l0 + 4; $t28 = $l3; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l2; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1175($l0, $l1) {
$t0 = f509(1078370, 4, 1078374, 102);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1176($l0, $l1) {
$t0 = f509(1079889, 4, 1079893, 133);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1177($l0, $l1) {
$t0 = f509(1079501, 4, 1079505, 48);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1178($l0, $l1, $l2) {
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
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
f416(($l3 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l7 = ord($__hbM[$t3]);
do {
$t4 = (($l2 & 255) !== 2);
if ($t4) { break 1; }
$l8 = $l7 & 255;
$t5 = ($l8 === 27);
if ($t5) { break 1; }
$t6 = ($l8 === 14);
if ($t6) { break 1; }
$t7 = f1179($l4, $l5);
f306(($l1 + 320) & 0xFFFFFFFF, $t7);
} while (false);
$t8 = $l1 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
do {
do {
do {
$t9 = $l1 + 544; if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
$t10 = $l9 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l5 = unpack('V', $__hbM, $t10)[1];
$t11 = $l5 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l1 < 24);
if ($t12) { break 1; }
$l1 = (($l1 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t13 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l1 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l5 + 16; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
break 2;
} while (false);
$t17 = f2853($l9, 4, 24);
$l1 = $t17;
$t18 = ($l1 === 0);
if ($t18) { break 2; }
} while (false);
$t19 = $l1 + 20; $t20 = $l2; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 16; $t22 = 4294967295; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 8; $t24 = $l7; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l1 + 4; $t26 = $l8; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1; $t28 = $l4; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 12; $t30 = $l6; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 4; $t32 = $l1; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0; $t34 = 29; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1179($l0, $l1) {
$t0 = f509(1079725, 4, 1079729, 76);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1180($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 240) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l6 = unpack('P', $__hbM, $t0)[1];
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
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$l3 = ((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF);
$l4 = $l3 & 255;
$l5 = ($l4 + 4294967243) & 0xFFFFFFFF;
$t2 = ($l5 > 25);
if ($t2) { break 1; }
$t3 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 43435011;
if ($t3) { break 2; }
} while (false);
do {
do {
$t4 = ($l4 + 4294967207) & 0xFFFFFFFF;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 4; } elseif ($t4 === 2) { break 3; } elseif ($t4 === 3) { break 2; } elseif ($t4 === 4) { break 2; } elseif ($t4 === 5) { break 2; } elseif ($t4 === 6) { break 2; } elseif ($t4 === 7) { break 5; } else { break 1; }
} while (false);
$t5 = ($l4 === 126);
if ($t5) { break 5; }
$t6 = ($l4 === 160);
if ($t6) { break 3; }
} while (false);
$t7 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t7) { break 22; }
$l5 = $l3 & 255;
$t8 = ($l5 + 4294967188) & 0xFFFFFFFF;
if ($t8 === 0) { break 12; } elseif ($t8 === 1) { break 20; } elseif ($t8 === 2) { break 13; } elseif ($t8 === 3) { break 7; } elseif ($t8 === 4) { break 21; } else { break 6; }
} while (false);
f385(($l2 + 128) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 128; if ($t9 + 1 > $__hbN) __oob($t9);
$l5 = ord($__hbM[$t9]);
$t10 = ($l5 === 255);
if ($t10) { break 4; }
$t11 = $l2 + 132; if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = unpack('V', $__hbM, $t11)[1];
break 23;
} while (false);
f1170(($l2 + 136) & 0xFFFFFFFF, $l1);
$t12 = $l2 + 140; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l2 + 136; if ($t13 + 1 > $__hbN) __oob($t13);
$l5 = ord($__hbM[$t13]);
break 22;
} while (false);
f1181(($l2 + 144) & 0xFFFFFFFF, $l1);
$l5 = 36;
$t14 = $l2 + 148; if ($t14 + 4 > $__hbN) __oob($t14);
$l1 = unpack('V', $__hbM, $t14)[1];
break 21;
} while (false);
f1182(($l2 + 152) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 156; if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = unpack('V', $__hbM, $t15)[1];
$t16 = $l2 + 152; if ($t16 + 1 > $__hbN) __oob($t16);
$l5 = ord($__hbM[$t16]);
break 20;
} while (false);
f1183(($l2 + 120) & 0xFFFFFFFF, $l1);
$l5 = 32;
$t17 = $l2 + 124; if ($t17 + 4 > $__hbN) __oob($t17);
$l1 = unpack('V', $__hbM, $t17)[1];
break 19;
} while (false);
do {
$t18 = ($l5 + 4294967265) & 0xFFFFFFFF;
if ($t18 === 0) { break 4; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 2; } elseif ($t18 === 3) { break 5; } elseif ($t18 === 4) { break 2; } elseif ($t18 === 5) { break 6; } else { break 1; }
} while (false);
do {
$t19 = ($l5 + 4294967134) & 0xFFFFFFFF;
if ($t19 === 0) { break 9; } elseif ($t19 === 1) { break 10; } else { break 1; }
} while (false);
$t20 = ($l5 === 24);
if ($t20) { break 2; }
$t21 = ($l5 === 51);
if ($t21) { break 13; }
} while (false);
f1183(($l2 + 16) & 0xFFFFFFFF, $l1);
$l5 = 32;
$t22 = $l2 + 20; if ($t22 + 4 > $__hbN) __oob($t22);
$l1 = unpack('V', $__hbM, $t22)[1];
break 17;
} while (false);
$l5 = 18;
$t23 = f1165($l1);
$l1 = $t23;
break 16;
} while (false);
f337($l1);
$t24 = $l2 + 168; $t25 = 4294967295; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$l5 = ($l6 & 0xFFFFFFFF);
$t26 = $l2 + 160; $t27 = $l5; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 548; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l2 + 164; $t30 = unpack('V', $__hbM, $t28)[1]; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
do {
$t31 = $l1 + 296; if ($t31 + 8 > $__hbN) __oob($t31);
$l6 = unpack('P', $__hbM, $t31)[1];
$t32 = (($l6 & 256) !== 0);
if ($t32) { break 1; }
$t33 = (((($l6 & 0xFFFFFFFF)) & 255) === 59);
if ($t33) { break 10; }
} while (false);
$t34 = $l1 + 544; if ($t34 + 4 > $__hbN) __oob($t34);
$l4 = unpack('V', $__hbM, $t34)[1];
$t35 = $l4 + 8; if ($t35 + 4 > $__hbN) __oob($t35);
$l5 = unpack('V', $__hbM, $t35)[1];
$t36 = $l5 + 16; if ($t36 + 4 > $__hbN) __oob($t36);
$l1 = unpack('V', $__hbM, $t36)[1];
$t37 = ($l1 < 12);
if ($t37) { break 7; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t38 = $l5; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = ($l1 < (unpack('V', $__hbM, $t38)[1]));
if ($t39) { break 7; }
$t40 = $l5 + 16; $t41 = $l1; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
break 8;
} while (false);
f1163(($l2 + 32) & 0xFFFFFFFF, $l1);
$l5 = 31;
$t42 = $l2 + 36; if ($t42 + 4 > $__hbN) __oob($t42);
$l1 = unpack('V', $__hbM, $t42)[1];
break 14;
} while (false);
f337($l1);
$t43 = $l1 + 548; if ($t43 + 4 > $__hbN) __oob($t43);
$l4 = unpack('V', $__hbM, $t43)[1];
do {
do {
$t44 = $l1 + 544; if ($t44 + 4 > $__hbN) __oob($t44);
$l3 = unpack('V', $__hbM, $t44)[1];
$t45 = $l3 + 8; if ($t45 + 4 > $__hbN) __oob($t45);
$l5 = unpack('V', $__hbM, $t45)[1];
$t46 = $l5 + 16; if ($t46 + 4 > $__hbN) __oob($t46);
$l1 = unpack('V', $__hbM, $t46)[1];
$t47 = ($l1 < 12);
if ($t47) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t48 = $l5; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = ($l1 < (unpack('V', $__hbM, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l5 + 16; $t51 = $l1; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
break 2;
} while (false);
$t52 = f2853($l3, 4, 12);
$l1 = $t52;
$t53 = ($l1 === 0);
if ($t53) { break 13; }
} while (false);
$t54 = $l1 + 8; $t55 = 4294967295; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 4; $t57 = $l4; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1; $t59 = ($l6 & 0xFFFFFFFF); if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$l5 = 13;
break 13;
} while (false);
f1162(($l2 + 56) & 0xFFFFFFFF, $l1);
$l5 = 27;
$t60 = $l2 + 60; if ($t60 + 4 > $__hbN) __oob($t60);
$l1 = unpack('V', $__hbM, $t60)[1];
break 12;
} while (false);
f1184(($l2 + 80) & 0xFFFFFFFF, $l1);
$t61 = $l2 + 84; if ($t61 + 4 > $__hbN) __oob($t61);
$l1 = unpack('V', $__hbM, $t61)[1];
$t62 = $l2 + 80; if ($t62 + 1 > $__hbN) __oob($t62);
$l5 = ord($__hbM[$t62]);
break 11;
} while (false);
f867(($l2 + 160) & 0xFFFFFFFF, $l1, 0);
$t63 = $l1 + 544; if ($t63 + 4 > $__hbN) __oob($t63);
$t64 = $l1 + 548; if ($t64 + 4 > $__hbN) __oob($t64);
$t65 = unpack('V', $__hbM, $t63)[1];
$t66 = unpack('V', $__hbM, $t64)[1];
$t67 = f424($l1, ($l2 + 160) & 0xFFFFFFFF);
f817(($l2 + 104) & 0xFFFFFFFF, $t65, ($l6 & 0xFFFFFFFF), $t66, 4, $t67);
$t68 = $l2 + 108; if ($t68 + 4 > $__hbN) __oob($t68);
$l1 = unpack('V', $__hbM, $t68)[1];
$l5 = 22;
break 10;
} while (false);
f1173(($l2 + 112) & 0xFFFFFFFF, $l1, 0);
$l5 = 26;
$t69 = $l2 + 116; if ($t69 + 4 > $__hbN) __oob($t69);
$l1 = unpack('V', $__hbM, $t69)[1];
break 9;
} while (false);
$t70 = f2853($l4, 4, 12);
$l1 = $t70;
$t71 = ($l1 === 0);
if ($t71) { break 7; }
} while (false);
$t72 = $l2 + 168; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = $l1 + 8; $t74 = unpack('V', $__hbM, $t72)[1]; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 160; if ($t75 + 8 > $__hbN) __oob($t75);
$t76 = $l1; $t77 = unpack('P', $__hbM, $t75)[1]; if ($t76 + 8 > $__hbN) __oob($t76);
__st64($__hbM, $t76, $t77);
$l5 = 10;
break 7;
} while (false);
f1185(($l2 + 24) & 0xFFFFFFFF, $l1, $l5, ($l2 + 160) & 0xFFFFFFFF);
$l5 = 30;
$t78 = $l2 + 28; if ($t78 + 4 > $__hbN) __oob($t78);
$l1 = unpack('V', $__hbM, $t78)[1];
break 6;
} while (false);
do {
$t79 = f357($l1);
$t80 = $t79;
if ($t80) { break 1; }
f1183(($l2 + 48) & 0xFFFFFFFF, $l1);
$l5 = 32;
$t81 = $l2 + 52; if ($t81 + 4 > $__hbN) __oob($t81);
$l1 = unpack('V', $__hbM, $t81)[1];
break 6;
} while (false);
$t82 = $l1 + 288; if ($t82 + 4 > $__hbN) __oob($t82);
$l5 = unpack('V', $__hbM, $t82)[1];
f337($l1);
f1186(($l2 + 40) & 0xFFFFFFFF, $l1, $l5);
$l5 = 30;
$t83 = $l2 + 44; if ($t83 + 4 > $__hbN) __oob($t83);
$l1 = unpack('V', $__hbM, $t83)[1];
break 5;
} while (false);
do {
$t84 = f361($l1);
$t85 = $t84;
if ($t85) { break 1; }
f1172(($l2 + 72) & 0xFFFFFFFF, $l1);
$l5 = 28;
$t86 = $l2 + 76; if ($t86 + 4 > $__hbN) __oob($t86);
$l1 = unpack('V', $__hbM, $t86)[1];
break 5;
} while (false);
f1166(($l2 + 64) & 0xFFFFFFFF, $l1);
$t87 = $l2 + 68; if ($t87 + 4 > $__hbN) __oob($t87);
$l1 = unpack('V', $__hbM, $t87)[1];
$t88 = $l2 + 64; if ($t88 + 1 > $__hbN) __oob($t88);
$l5 = ord($__hbM[$t88]);
break 4;
} while (false);
f346(($l2 + 160) & 0xFFFFFFFF, $l1);
$t89 = $l1 + 288; if ($t89 + 8 > $__hbN) __oob($t89);
$l6 = unpack('P', $__hbM, $t89)[1];
f337($l1);
do {
$t90 = $l1 + 296; if ($t90 + 1 > $__hbN) __oob($t90);
$t91 = (((((ord($__hbM[$t90])) + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t91) { break 1; }
f348($l1, ($l2 + 160) & 0xFFFFFFFF);
f1183(($l2 + 96) & 0xFFFFFFFF, $l1);
$l5 = 32;
$t92 = $l2 + 100; if ($t92 + 4 > $__hbN) __oob($t92);
$l1 = unpack('V', $__hbM, $t92)[1];
break 4;
} while (false);
f1187(($l2 + 88) & 0xFFFFFFFF, $l1, ($l6 & 0xFFFFFFFF));
$t93 = $l2 + 92; if ($t93 + 4 > $__hbN) __oob($t93);
$l1 = unpack('V', $__hbM, $t93)[1];
f376(($l2 + 160) & 0xFFFFFFFF);
$l5 = 22;
break 3;
} while (false);
f1170(($l2 + 8) & 0xFFFFFFFF, $l1);
$t94 = $l2 + 12; if ($t94 + 4 > $__hbN) __oob($t94);
$l1 = unpack('V', $__hbM, $t94)[1];
$t95 = $l2 + 8; if ($t95 + 1 > $__hbN) __oob($t95);
$l5 = ord($__hbM[$t95]);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t96 = $l0; $t97 = $l5; if ($t96 + 1 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255);
$t98 = $l0 + 4; $t99 = $l1; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
$__hbG0 = ($l2 + 240) & 0xFFFFFFFF;
}

function f1181($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
f1180(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l1 + 544; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 548; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
f828($l2, unpack('V', $__hbM, $t1)[1], $l3, unpack('V', $__hbM, $t2)[1], ord($__hbM[$t3]), unpack('V', $__hbM, $t4)[1], 0);
$t5 = $l2; if ($t5 + 1 > $__hbN) __oob($t5);
$l1 = ord($__hbM[$t5]);
$t6 = $l2 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 4; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1182($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$l5 = ($l4 + 4294967177) & 0xFFFFFFFF;
$t2 = ($l5 > 14);
if ($t2) { break 1; }
$t3 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 26625;
if ($t3) { break 2; }
} while (false);
do {
$t4 = ($l4 + 4294967196) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 1; } elseif ($t4 === 3) { break 2; } else { break 1; }
} while (false);
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 8; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = $l2 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
f827($l2, unpack('V', $__hbM, $t5)[1], $l3, unpack('V', $__hbM, $t6)[1], ord($__hbM[$t7]), unpack('V', $__hbM, $t8)[1], 0);
$l5 = 35;
$t9 = $l2 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
break 2;
} while (false);
$t10 = $l1 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
do {
do {
$t11 = $l1 + 544; if ($t11 + 4 > $__hbN) __oob($t11);
$l6 = unpack('V', $__hbM, $t11)[1];
$t12 = $l6 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
$t13 = $l5 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$l1 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l1 < 12);
if ($t14) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t15 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l1 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l5 + 16; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = f2853($l6, 4, 12);
$l1 = $t19;
$t20 = ($l1 === 0);
if ($t20) { break 3; }
} while (false);
$t21 = $l1 + 8; $t22 = 4294967295; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 4; $t24 = $l4; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; $t26 = $l3; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$l5 = 37;
} while (false);
$t27 = $l0 + 4; $t28 = $l1; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l5; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1183($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f1164(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
$t3 = f1192($l1);
$l6 = $t3;
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
f408($l2, unpack('V', $__hbM, $t4)[1], $l3, unpack('V', $__hbM, $t5)[1], $l5, $l4, $l6);
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$l1 = ord($__hbM[$t6]);
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 4; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1184($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
f283($l1, 133);
do {
do {
do {
$t3 = $l1 + 358; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 1);
if ($t4) { break 1; }
$l1 = $l4;
break 2;
} while (false);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
do {
do {
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$t7 = $l7 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l8 = unpack('V', $__hbM, $t7)[1];
$t8 = $l8 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 < 20);
if ($t9) { break 1; }
$l1 = (($l1 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t10 = $l8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ($l1 < (unpack('V', $__hbM, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l8 + 16; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = f2853($l7, 4, 20);
$l1 = $t14;
$t15 = ($l1 === 0);
if ($t15) { break 3; }
} while (false);
$t16 = $l1 + 16; $t17 = 4294967295; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 12; $t19 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 8; $t21 = $l5; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
$t22 = $l1 + 4; $t23 = $l6; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; $t25 = $l3; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$l5 = 34;
} while (false);
$t26 = $l0; $t27 = $l5; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$t28 = $l0 + 4; $t29 = $l1; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1185($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l4;
f337($l1);
f323(($l4 + 24) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 28; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 40; $t2 = $l5; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 24; if ($t3 + 1 > $__hbN) __oob($t3);
$l6 = ord($__hbM[$t3]);
$t4 = $l4 + 36; $t5 = $l6; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
f2577(($l4 + 16) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
$t6 = $l4 + 60; $t7 = 4294967295; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 56; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 52; $t11 = $l6; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$t12 = $l4 + 16; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l4 + 44; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l1 + 544; if ($t15 + 4 > $__hbN) __oob($t15);
$l5 = unpack('V', $__hbM, $t15)[1];
$t16 = $l1 + 548; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
$t17 = $l4 + 64; $t18 = 1; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l3 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l4 + 76; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l3; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l4 + 68; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
f407(($l4 + 8) & 0xFFFFFFFF, $l5, $l2, $l1, ($l4 + 64) & 0xFFFFFFFF, 0, ($l4 + 44) & 0xFFFFFFFF);
$t25 = $l4 + 8; if ($t25 + 1 > $__hbN) __oob($t25);
$l1 = ord($__hbM[$t25]);
$t26 = $l4 + 12; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l0 + 4; $t28 = unpack('V', $__hbM, $t26)[1]; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l1; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$__hbG0 = ($l4 + 80) & 0xFFFFFFFF;
}

function f1186($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 31);
if ($t1) { break 1; }
f864(($l3 + 36) & 0xFFFFFFFF, $l1);
$t2 = f423($l1, ($l3 + 36) & 0xFFFFFFFF);
$t3 = $l3 + 24; $t4 = $t2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l4 = 0;
break 2;
} while (false);
f1188(($l3 + 24) & 0xFFFFFFFF, $l1);
$l4 = 1;
} while (false);
$t5 = $l3 + 68; $t6 = 255; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l3 + 20; $t8 = $l4; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
do {
do {
$t9 = f334($l1, 59);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = $l1 + 548; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
break 2;
} while (false);
$t12 = $l1 + 288; if ($t12 + 4 > $__hbN) __oob($t12);
$l4 = unpack('V', $__hbM, $t12)[1];
f323(($l3 + 8) & 0xFFFFFFFF, $l1);
$t13 = $l3 + 76; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 60; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l3 + 72; $t19 = unpack('V', $__hbM, $t17)[1]; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3 + 8; if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = $l3 + 68; $t22 = ord($__hbM[$t20]); if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l1 + 548; if ($t23 + 4 > $__hbN) __oob($t23);
$l4 = unpack('V', $__hbM, $t23)[1];
$t24 = $l3 + 64; $t25 = $l4; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
$t26 = $l1 + 544; if ($t26 + 4 > $__hbN) __oob($t26);
f407($l3, unpack('V', $__hbM, $t26)[1], $l2, $l4, ($l3 + 20) & 0xFFFFFFFF, 1, ($l3 + 60) & 0xFFFFFFFF);
$t27 = $l3; if ($t27 + 1 > $__hbN) __oob($t27);
$l1 = ord($__hbM[$t27]);
$t28 = $l3 + 4; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l0 + 4; $t30 = unpack('V', $__hbM, $t28)[1]; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = $l1; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$__hbG0 = ($l3 + 80) & 0xFFFFFFFF;
}

function f1187($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f894(($l3 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f820(unpack('V', $__hbM, $t0)[1], $l2, $l4, 1, ord($__hbM[$t2]), unpack('V', $__hbM, $t3)[1]);
$l5 = $t4;
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
f817($l3, unpack('V', $__hbM, $t5)[1], $l2, $l4, 5, $l5);
$t6 = $l3; if ($t6 + 1 > $__hbN) __oob($t6);
$l1 = ord($__hbM[$t6]);
$t7 = $l3 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 4; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1188($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f337($l1);
$t1 = $l0 + 8; $t2 = 4294967295; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f1189($l0, $l1) {
$t0 = f509(1077953, 4, 1077957, 24);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1190($l0) {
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
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f283($l0, 109);
$t1 = $l0 + 288; if ($t1 + 8 > $__hbN) __oob($t1);
$l8 = unpack('P', $__hbM, $t1)[1];
do {
do {
do {
$t2 = $l0 + 296; if ($t2 + 8 > $__hbN) __oob($t2);
$l9 = unpack('P', $__hbM, $t2)[1];
$l2 = (($l9 & 0xFFFFFFFF)) & 255;
$t3 = ($l2 === 52);
if ($t3) { break 1; }
$t4 = ($l2 !== 38);
if ($t4) { break 2; }
} while (false);
$t5 = (($l9 & 65536) === 0);
if ($t5) { break 2; }
} while (false);
$t6 = f1205(($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF));
f306(($l0 + 320) & 0xFFFFFFFF, $t6);
} while (false);
f775(($l1 + 16) & 0xFFFFFFFF, $l0);
$t7 = $l0 + 288; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = unpack('V', $__hbM, $t9)[1];
f337($l0);
$t10 = $l0 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$l5 = unpack('V', $__hbM, $t10)[1];
$t11 = f413($l4, $l2);
$l6 = $t11;
$t12 = $l1 + 48; $t13 = 4294967295; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 44; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 40; $t17 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 36; $t19 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 32; $t21 = $l5; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 28; $t23 = $l3; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
f283($l0, 99);
do {
do {
do {
$t24 = $l0 + 296; if ($t24 + 1 > $__hbN) __oob($t24);
$t25 = ((ord($__hbM[$t24])) === 109);
if ($t25) { break 1; }
f316(($l1 + 8) & 0xFFFFFFFF, $l0);
$t26 = $l1 + 12; if ($t26 + 4 > $__hbN) __oob($t26);
$l2 = unpack('V', $__hbM, $t26)[1];
$t27 = $l1 + 8; if ($t27 + 1 > $__hbN) __oob($t27);
$l4 = ord($__hbM[$t27]);
break 2;
} while (false);
f1206(($l1 + 52) & 0xFFFFFFFF, $l0);
do {
do {
$t28 = $l0 + 544; if ($t28 + 4 > $__hbN) __oob($t28);
$l5 = unpack('V', $__hbM, $t28)[1];
$t29 = $l5 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l4 = unpack('V', $__hbM, $t29)[1];
$t30 = $l4 + 16; if ($t30 + 4 > $__hbN) __oob($t30);
$l2 = unpack('V', $__hbM, $t30)[1];
$t31 = ($l2 < 28);
if ($t31) { break 1; }
$l2 = (($l2 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t32 = $l4; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = ($l2 < (unpack('V', $__hbM, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l4 + 16; $t35 = $l2; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = f2853($l5, 4, 28);
$l2 = $t36;
$t37 = ($l2 === 0);
if ($t37) { break 3; }
} while (false);
$t38 = $l1 + 76; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l2 + 24; $t40 = unpack('V', $__hbM, $t38)[1]; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 68; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l2 + 16; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$t44 = $l1 + 60; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l2 + 8; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$t47 = $l1 + 52; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l2; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
$l4 = 23;
} while (false);
$t50 = $l0 + 544; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = $l0 + 548; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = unpack('V', $__hbM, $t50)[1];
$t53 = unpack('V', $__hbM, $t51)[1];
$t54 = f423($l0, ($l1 + 28) & 0xFFFFFFFF);
$t55 = f818($t52, $l3, $t53, 0, 64, $t54, $l4, $l2, 0, 0, 0);
$l5 = $t55;
do {
do {
$t56 = $l0 + 544; if ($t56 + 4 > $__hbN) __oob($t56);
$l4 = unpack('V', $__hbM, $t56)[1];
$t57 = $l4 + 8; if ($t57 + 4 > $__hbN) __oob($t57);
$l3 = unpack('V', $__hbM, $t57)[1];
$t58 = $l3 + 16; if ($t58 + 4 > $__hbN) __oob($t58);
$l2 = unpack('V', $__hbM, $t58)[1];
$t59 = ($l2 < 8);
if ($t59) { break 1; }
$l2 = (($l2 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t60 = $l3; if ($t60 + 4 > $__hbN) __oob($t60);
$t61 = ($l2 < (unpack('V', $__hbM, $t60)[1]));
if ($t61) { break 1; }
$t62 = $l3 + 16; $t63 = $l2; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
break 2;
} while (false);
$t64 = f2853($l4, 4, 8);
$l2 = $t64;
$t65 = ($l2 === 0);
if ($t65) { break 2; }
} while (false);
$t66 = $l2 + 4; $t67 = $l5; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2; $t69 = 0; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 64; $t71 = $l4; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1 + 56; $t73 = 4294967297; if ($t72 + 8 > $__hbN) __oob($t72);
__st64($__hbM, $t72, $t73);
$t74 = $l1 + 52; $t75 = $l2; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = f334($l0, 100);
f283($l0, 132);
$t77 = $l0 + 544; if ($t77 + 4 > $__hbN) __oob($t77);
$t78 = $l0 + 548; if ($t78 + 4 > $__hbN) __oob($t78);
$t79 = f821(unpack('V', $__hbM, $t77)[1], ($l7 & 0xFFFFFFFF), unpack('V', $__hbM, $t78)[1], ($l1 + 52) & 0xFFFFFFFF);
$l0 = $t79;
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1191($l0, $l1) {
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
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f864($l2, $l1);
$t1 = $l2 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
do {
do {
do {
do {
$t3 = $l1 + 544; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = $l6 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l7 = unpack('V', $__hbM, $t4)[1];
$t5 = $l7 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l8 < 24);
if ($t6) { break 1; }
$l8 = (($l8 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t7 = $l7; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ($l8 < (unpack('V', $__hbM, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l7 + 16; $t10 = $l8; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l6, 4, 24);
$l8 = $t11;
$t12 = ($l8 === 0);
if ($t12) { break 2; }
} while (false);
$t13 = $l8 + 4; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8; $t16 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8 + 20; $t18 = 4294967295; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$l7 = ($l2 + 8) & 0xFFFFFFFF;
$t19 = $l7; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l8 + 8; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l7 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l8 + 16; $t24 = unpack('V', $__hbM, $t22)[1]; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$l5 = 0;
while (true) {
$t25 = f334($l1, 101);
$t26 = ($t25 === 0);
if ($t26) { break 3; }
f864(($l2 + 24) & 0xFFFFFFFF, $l1);
$t27 = $l1 + 548; if ($t27 + 4 > $__hbN) __oob($t27);
$l6 = unpack('V', $__hbM, $t27)[1];
do {
do {
$t28 = $l1 + 544; if ($t28 + 4 > $__hbN) __oob($t28);
$l9 = unpack('V', $__hbM, $t28)[1];
$t29 = $l9 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l4 = unpack('V', $__hbM, $t29)[1];
$t30 = $l4 + 16; if ($t30 + 4 > $__hbN) __oob($t30);
$l7 = unpack('V', $__hbM, $t30)[1];
$t31 = ($l7 < 44);
if ($t31) { break 1; }
$l7 = (($l7 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t32 = $l4; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = ($l7 < (unpack('V', $__hbM, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l4 + 16; $t35 = $l7; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = f2853($l9, 4, 44);
$l7 = $t36;
$t37 = ($l7 === 0);
if ($t37) { break 3; }
} while (false);
$t38 = $l7 + 12; $t39 = $l8; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l7 + 4; $t41 = $l6; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7; $t43 = $l3; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l2 + 24; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l7 + 16; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$t47 = $l2 + 32; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l7 + 24; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
$t50 = $l2 + 40; if ($t50 + 8 > $__hbN) __oob($t50);
$t51 = $l7 + 32; $t52 = unpack('P', $__hbM, $t50)[1]; if ($t51 + 8 > $__hbN) __oob($t51);
__st64($__hbM, $t51, $t52);
$t53 = $l7 + 40; $t54 = 4294967295; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l7 + 8; $t56 = $l5 & 1; if ($t55 + 1 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255);
$l8 = $l7;
$l5 = 1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t57 = $l0 + 4; $t58 = $l8; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l0; $t60 = $l5 & 1; if ($t59 + 1 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f1192($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 297; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (ord($__hbM[$t0])) & 1;
if ($t1) { break 1; }
$t2 = f783($l0);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l6 = unpack('P', $__hbM, $t4)[1];
f283($l0, 107);
$l3 = ($l6 & 0xFFFFFFFF);
f322(($l1 + 8) & 0xFFFFFFFF, $l0, 130, 100, $l3, ((__shru64($l6, 32)) & 0xFFFFFFFF));
$t5 = $l1 + 16; if ($t5 + 8 > $__hbN) __oob($t5);
$l6 = unpack('P', $__hbM, $t5)[1];
$t6 = $l1 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
f283($l0, 130);
$t8 = $l0 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
do {
$t9 = $l2;
if ($t9) { break 1; }
$t10 = f1203($l3, $l5);
f306(($l0 + 320) & 0xFFFFFFFF, $t10);
} while (false);
$t11 = $l0 + 544; if ($t11 + 4 > $__hbN) __oob($t11);
$l0 = unpack('V', $__hbM, $t11)[1];
$t12 = $l1 + 16; $t13 = $l6; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l1 + 12; $t15 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 8; $t17 = $l4; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = f821($l0, $l3, $l5, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t18;
} while (false);
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}

function f1193($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = f985($l2);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
f914(($l1 + 12) & 0xFFFFFFFF, $l0, 0, 0);
$t3 = $l0 + 296; if ($t3 + 1 > $__hbN) __oob($t3);
$l2 = ord($__hbM[$t3]);
} while (false);
do {
do {
do {
$t4 = f877($l2);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = (($l2 & 255) !== 31);
if ($t6) { break 2; }
} while (false);
f337($l0);
$l2 = 1;
break 2;
} while (false);
do {
$t7 = (($l2 & 254) !== 108);
if ($t7) { break 1; }
$t8 = $l0 + 160; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = $l0 + 328; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = unpack('V', $__hbM, $t9)[1];
f961($l1, $l0);
$t10 = $l0 + 296; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) < 2);
if ($t11) { break 1; }
$t12 = $l0 + 312; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = unpack('V', $__hbM, $t12)[1];
if ($t13) { break 1; }
$l2 = 1;
$t14 = $l0 + 160; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l0 + 328; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ((($l3 + $l4) & 0xFFFFFFFF) === (((unpack('V', $__hbM, $t14)[1]) + (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF));
if ($t16) { break 2; }
} while (false);
$l2 = 0;
} while (false);
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}

function f1194($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$l3 = ($l2 + 4294967194) & 0xFFFFFFFF;
$t1 = ($l3 > 7);
if ($t1) { break 1; }
$t2 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 193;
if ($t2) { break 2; }
} while (false);
$t3 = ($l2 === 166);
if ($t3) { break 1; }
$t4 = f353($l2);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = f985($l2);
$l3 = $t6;
$t7 = ($l2 === 168);
if ($t7) { break 1; }
$t8 = $l3;
if ($t8) { break 1; }
$t9 = f1159($l0, $l1 ^ 1);
$s0 = $t9;
return $s0;
} while (false);
return 1;
}

function f1195($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 103);
if ($t1) { break 1; }
$l1 = 255;
$l3 = 0;
break 2;
} while (false);
f337($l1);
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l1 = ord($__hbM[$t3]);
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

