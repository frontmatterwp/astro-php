<?php
namespace AstroValidation;
function f835($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 71; $t2 = 0; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
f937(($l2 + 56) & 0xFFFFFFFF, $l1, ($l2 + 71) & 0xFFFFFFFF);
$t3 = $l2 + 56; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = $l2 + 60; if ($t4 + 4 > $__hbN) __oob($t4);
f912(($l2 + 48) & 0xFFFFFFFF, $l1, $l3, ord($__hbM[$t3]), unpack('V', $__hbM, $t4)[1], ($l2 + 71) & 0xFFFFFFFF);
$t5 = $l2 + 52; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 76; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 48; if ($t8 + 1 > $__hbN) __oob($t8);
$l5 = ord($__hbM[$t8]);
$t9 = $l2 + 72; $t10 = $l5; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
do {
do {
$t11 = $l2 + 71; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) === 1);
if ($t12) { break 1; }
$l6 = $l5;
break 2;
} while (false);
do {
$t13 = $l1 + 553; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = (((ord($__hbM[$t13])) & 16) === 0);
if ($t14) { break 1; }
f2577(($l2 + 40) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t15 = $l2 + 40; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l2 + 44; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = f938(unpack('V', $__hbM, $t15)[1], unpack('V', $__hbM, $t16)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t17);
} while (false);
$l6 = 38;
do {
$t18 = (($l5 & 255) !== 38);
if ($t18) { break 1; }
$l3 = ($l4 + 8) & 0xFFFFFFFF;
f2577(($l2 + 24) & 0xFFFFFFFF, $l3);
$t19 = $l2 + 28; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
$t20 = $l2 + 24; if ($t20 + 4 > $__hbN) __oob($t20);
$l7 = unpack('V', $__hbM, $t20)[1];
$t21 = $l1 + 544; if ($t21 + 4 > $__hbN) __oob($t21);
f691(($l2 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__hbM, $t21)[1]);
$t22 = $l2 + 16; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = $l2 + 20; if ($t23 + 4 > $__hbN) __oob($t23);
f886(($l2 + 8) & 0xFFFFFFFF, $l1, $l7, $l5, ord($__hbM[$t22]), unpack('V', $__hbM, $t23)[1]);
$t24 = $l2 + 8; if ($t24 + 1 > $__hbN) __oob($t24);
$l1 = ord($__hbM[$t24]);
$t25 = $l2 + 12; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l4 + 12; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 8; $t29 = $l1; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
break 2;
} while (false);
$t30 = $l1 + 548; if ($t30 + 4 > $__hbN) __oob($t30);
f886(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, unpack('V', $__hbM, $t30)[1], $l5, $l4);
$t31 = $l2 + 36; if ($t31 + 4 > $__hbN) __oob($t31);
$l4 = unpack('V', $__hbM, $t31)[1];
$t32 = $l2 + 32; if ($t32 + 1 > $__hbN) __oob($t32);
$l6 = ord($__hbM[$t32]);
} while (false);
$t33 = $l0 + 4; $t34 = $l4; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = $l6; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f836($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
f837($l0, $l1, $l2, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
}

function f837($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
$l1 = $l1 & 255;
$t0 = ($l1 !== 5);
if ($t0) { break 1; }
$t1 = $l2 & 4;
if ($t1) { break 2; }
} while (false);
$t2 = ($l1 !== 88);
if ($t2) { break 2; }
$t3 = (($l2 & 2) === 0);
if ($t3) { break 2; }
f764($l5, $l0);
$l2 = 0;
do {
$t4 = $l5 + 9; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ord($__hbM[$t4]);
if ($t5) { break 1; }
$t6 = $l5 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = f843(ord($__hbM[$t6]));
$l2 = $t7;
} while (false);
$t8 = f910(1069181, 5, $l3, $l4, $l2);
f306(($l0 + 320) & 0xFFFFFFFF, $t8);
break 2;
} while (false);
$t9 = f911(1069176, 5, $l3, $l4);
f306(($l0 + 320) & 0xFFFFFFFF, $t9);
} while (false);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f838($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = ((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l3 & 255) === 168);
if ($t1) { break 1; }
$t2 = $l0 + 8; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = 4; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 12; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
do {
$t9 = $l1 + 544; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = unpack('V', $__hbM, $t9)[1];
$t10 = $l4 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l5 = unpack('V', $__hbM, $t10)[1];
$t11 = $l5 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l6 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l6 < 20);
if ($t12) { break 1; }
$l6 = (($l6 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t13 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l6 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l5 + 16; $t16 = $l6; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
break 2;
} while (false);
$t17 = f2853($l4, 4, 20);
$l6 = $t17;
$t18 = ($l6 === 0);
if ($t18) { break 2; }
} while (false);
$t19 = $l2 + 24; $t20 = $l4; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 16; $t22 = 4294967296; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l2 + 12; $t24 = $l6; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$l5 = 0;
while (true) {
do {
$t25 = (($l3 & 255) === 168);
if ($t25) { break 1; }
$t26 = $l2 + 20; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l0 + 8; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l2 + 12; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l0; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
break 5;
} while (false);
f834(($l2 + 28) & 0xFFFFFFFF, $l1);
do {
$t32 = $l2 + 20; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = ($l5 !== (unpack('V', $__hbM, $t32)[1]));
if ($t33) { break 1; }
$t34 = f640(($l2 + 12) & 0xFFFFFFFF, $l5, 1);
$t35 = (($t34 & 255) !== 2);
if ($t35) { break 4; }
$t36 = $l2 + 12; if ($t36 + 4 > $__hbN) __oob($t36);
$l6 = unpack('V', $__hbM, $t36)[1];
$t37 = $l2 + 16; if ($t37 + 4 > $__hbN) __oob($t37);
$l5 = unpack('V', $__hbM, $t37)[1];
} while (false);
$l3 = ($l6 + (__mul32($l5, 20))) & 0xFFFFFFFF;
$t38 = $l2 + 44; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l3 + 16; $t40 = unpack('V', $__hbM, $t38)[1]; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 36; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l3 + 8; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$t44 = $l2 + 28; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l3; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t47 = $l2 + 16; $t48 = $l5; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1 + 296; if ($t49 + 1 > $__hbN) __oob($t49);
$l3 = ord($__hbM[$t49]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f839($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 88);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t2 = $l0 + 553; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = (((ord($__hbM[$t2])) & 2) === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t4 = f349($l0);
return $t4;
}

function f840($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f337($l0);
f316(($l1 + 8) & 0xFFFFFFFF, $l0);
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
$t7 = ($l0 < 20);
if ($t7) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t8 = $l6; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ($l0 < (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l6 + 16; $t11 = $l0; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$t12 = f2853($l5, 4, 20);
$l0 = $t12;
$t13 = $l0;
if ($t13) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l0 + 16; $t15 = 4294967295; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 8; $t17 = $l4; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$t18 = $l0 + 4; $t19 = $l2; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l7; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 12; $t23 = $l3; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f841($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l7 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l7;
$t0 = $l7 + 28; $t1 = $l4; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l7 + 24; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l7 + 20; $t5 = $l6; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l7 + 16; $t7 = $l5; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l7 + 12; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l7 + 8; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 544; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l7 + 4; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
f2682(($l7 + 32) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF);
do {
do {
do {
$t15 = $l7 + 48; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = unpack('V', $__hbM, $t15)[1];
if ($t16) { break 1; }
$t17 = $l7 + 32; if ($t17 + 4 > $__hbN) __oob($t17);
f306(($l0 + 320) & 0xFFFFFFFF, unpack('V', $__hbM, $t17)[1]);
$l0 = 0;
break 2;
} while (false);
do {
do {
$t18 = $l1 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l4 = unpack('V', $__hbM, $t18)[1];
$t19 = $l4 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$l0 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l0 < 32);
if ($t20) { break 1; }
$l0 = (($l0 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t21 = $l4; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ($l0 < (unpack('V', $__hbM, $t21)[1]));
if ($t22) { break 1; }
$t23 = $l4 + 16; $t24 = $l0; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
break 2;
} while (false);
$t25 = f2853($l1, 4, 32);
$l0 = $t25;
$t26 = ($l0 === 0);
if ($t26) { break 3; }
} while (false);
$t27 = $l7 + 56; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0 + 24; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l7 + 48; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0 + 16; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l7 + 40; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l0 + 8; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l7 + 32; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l0; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
} while (false);
$__hbG0 = ($l7 + 64) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f842($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f764($l1, $l0);
$l0 = 0;
do {
$t0 = $l1 + 9; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l2 = ord($__hbM[$t2]);
$t3 = ($l2 === 43);
if ($t3) { break 1; }
$t4 = ($l2 === 75);
if ($t4) { break 1; }
$t5 = f843($l2);
$l0 = $t5;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f843($l0) {
do {
$t0 = f927($l0);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t2 = f905($l0);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
return (int)((((($l0 + 4294967292) & 0xFFFFFFFF) & 255) < 88));
}

function f844($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = f845($l2);
$t2 = $t1;
if ($t2) { break 1; }
do {
$l2 = $l2 & 255;
$t3 = ($l2 === 107);
if ($t3) { break 1; }
$l1 = 1;
$t4 = ($l2 !== 5);
if ($t4) { break 2; }
$s0 = 0;
return $s0;
} while (false);
$t5 = $l0 + 542; if ($t5 + 1 > $__hbN) __oob($t5);
$l1 = (int)(((ord($__hbM[$t5])) !== 0));
} while (false);
return $l1;
}

function f845($l0) {
$l1 = 0;
do {
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967200) & 0xFFFFFFFF;
$t0 = ($l0 > 27);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 134283265;
if ($t1) { break 2; }
} while (false);
$l0 = 0;
do {
$t2 = ($l1 + 4294967262) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 2; } else { break 1; }
} while (false);
$t3 = ($l1 === 147);
if ($t3) { break 1; }
$t4 = ($l1 !== 14);
if ($t4) { break 2; }
} while (false);
$l0 = 1;
} while (false);
return $l0;
}

function f846($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l7;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l11 = unpack('P', $__hbM, $t0)[1];
f283($l1, 110);
$t1 = $l1 + 553; if ($t1 + 1 > $__hbN) __oob($t1);
$l8 = ord($__hbM[$t1]);
$t2 = $l1 + 553; $t3 = ($l8 & 238) | 1; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
f308(($l7 + 8) & 0xFFFFFFFF, $l1, 133, 100, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
$t4 = $l1 + 553; $t5 = $l8; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
f283($l1, 133);
$t6 = $l1 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$l9 = unpack('V', $__hbM, $t6)[1];
do {
do {
$t7 = $l1 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
$l10 = unpack('V', $__hbM, $t7)[1];
$t8 = $l10 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$t9 = $l8 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l1 < 44);
if ($t10) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t11 = $l8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l1 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l8 + 16; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l10, 4, 44);
$l1 = $t15;
$t16 = $l1;
if ($t16) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l1 + 16; $t18 = $l6; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 12; $t20 = $l4; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 8; $t22 = $l3; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l1 + 4; $t24 = $l9; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; $t26 = $l2; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l7 + 8; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l1 + 20; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l7 + 16; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l1 + 28; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l1 + 41; $t34 = 0; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l1 + 40; $t36 = $l5; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
$t37 = $l1 + 36; $t38 = 4294967295; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 4; $t40 = $l1; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = 15; if ($t41 + 1 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255);
$__hbG0 = ($l7 + 32) & 0xFFFFFFFF;
}

function f847($l0, $l1) {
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
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
$l3 = ((($l7 & 0xFFFFFFFF)) + 100) & 0xFFFFFFFF;
$t1 = (($l3 & 255) < 4);
if ($t1) { break 1; }
f263($l0, $l1);
break 2;
} while (false);
$t2 = $l1 + 304; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$l8 = unpack('P', $__hbM, $t3)[1];
$l4 = ($l8 & 0xFFFFFFFF);
$l5 = ((unpack('V', $__hbM, $t2)[1]) + $l4) & 0xFFFFFFFF;
$l4 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l4) & 0xFFFFFFFF;
f394(($l2 + 8) & 0xFFFFFFFF, $l5, $l4, 110);
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l6 === 0);
if ($t5) { break 2; }
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
f848($l2, $l6, unpack('V', $__hbM, $t6)[1], 2576914325 >> (((($l3 << (3 & 31)) & 0xFFFFFFFF) & 248) & 31), (int)((($l7 & 4294967296) !== 0)), unpack('V', $__hbM, $t7)[1]);
$t8 = $l2; if ($t8 + 8 > $__hbN) __oob($t8);
$l7 = unpack('P', $__hbM, $t8)[1];
f337($l1);
$t9 = $l0 + 28; $t10 = $l3; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l0 + 24; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 20; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 16; $t16 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 8; $t18 = $l7; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l0; $t20 = $l8; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2988(1068996);
throw new \RuntimeException('wasm trap: unreachable');
}

function f848($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l6;
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$t1 = $l6 + 48; $t2 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l6 + 44; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l6 + 40; $t6 = 4294967295; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
f673(($l6 + 40) & 0xFFFFFFFF, $l1, $l2, 95, 1, 0);
} while (false);
$l2 = 2;
$l4 = 2;
do {
do {
do {
do {
do {
do {
do {
$t7 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 1; } elseif ($t7 === 2) { break 6; } elseif ($t7 === 3) { break 5; } elseif ($t7 === 4) { break 3; } else { break 1; }
} while (false);
f2953(1067337, 40, 1085168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l6 + 40; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) === 4294967295);
if ($t9) { break 2; }
$t10 = $l6 + 44; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l6 + 48; if ($t11 + 4 > $__hbN) __oob($t11);
f880(($l6 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1], $l5);
$t12 = $l6 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
$t13 = $l6 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
break 5;
} while (false);
$l4 = 16;
break 3;
} while (false);
$t14 = $l6 + 48; if ($t14 + 4 > $__hbN) __oob($t14);
$l3 = unpack('V', $__hbM, $t14)[1];
$t15 = $l6 + 44; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
break 3;
} while (false);
$l4 = 8;
} while (false);
f2580(($l6 + 32) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
$t16 = $l6 + 32; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l6 + 36; if ($t17 + 4 > $__hbN) __oob($t17);
f522(($l6 + 24) & 0xFFFFFFFF, unpack('V', $__hbM, $t16)[1], unpack('V', $__hbM, $t17)[1], 2, 1085120);
$t18 = $l6 + 24; if ($t18 + 4 > $__hbN) __oob($t18);
$l3 = unpack('V', $__hbM, $t18)[1];
$t19 = $l6 + 28; if ($t19 + 4 > $__hbN) __oob($t19);
$l1 = unpack('V', $__hbM, $t19)[1];
f1476(($l6 + 16) & 0xFFFFFFFF, $l3, $l1, 45);
do {
$t20 = $l6 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$l7 = unpack('V', $__hbM, $t20)[1];
$t21 = ($l7 === 0);
if ($t21) { break 1; }
$t22 = $l6 + 20; if ($t22 + 4 > $__hbN) __oob($t22);
$l2 = unpack('V', $__hbM, $t22)[1];
$t23 = f1474($l7, $l2, 43);
$l8 = $t23;
$l3 = ($l8) ? $l3 : $l7;
$l1 = ($l8) ? $l1 : $l2;
$l2 = 0;
} while (false);
f1611(($l6 + 68) & 0xFFFFFFFF, $l3, $l1, $l4);
do {
do {
$t24 = $l6 + 68; if ($t24 + 4 > $__hbN) __oob($t24);
$l3 = unpack('V', $__hbM, $t24)[1];
$t25 = ($l3 === 4294967294);
if ($t25) { break 1; }
$t26 = $l6 + 76; if ($t26 + 4 > $__hbN) __oob($t26);
$l1 = unpack('V', $__hbM, $t26)[1];
$t27 = $l6 + 72; if ($t27 + 4 > $__hbN) __oob($t27);
$l4 = unpack('V', $__hbM, $t27)[1];
do {
do {
do {
$t28 = ($l3 === 4294967295);
if ($t28) { break 1; }
$t29 = ($l1 === 0);
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = $l4 & 1;
if ($t30) { break 2; }
} while (false);
$l2 = 1;
} while (false);
$t31 = $l6 + 64; $t32 = $l2; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$t33 = $l6 + 60; $t34 = $l1; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l6 + 56; $t36 = $l4; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l6 + 52; $t38 = $l3; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l6 + 80; $t40 = $l5; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l6 + 76; $t42 = 1; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l6 + 68; $t44 = 4294967297; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l6 + 88; $t46 = 22; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l6 + 84; $t48 = ($l6 + 52) & 0xFFFFFFFF; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = f1296(($l6 + 68) & 0xFFFFFFFF, 1049605, ($l6 + 84) & 0xFFFFFFFF);
$t50 = $t49;
if ($t50) { break 2; }
$t51 = $l6 + 68; if ($t51 + 4 > $__hbN) __oob($t51);
$l2 = unpack('V', $__hbM, $t51)[1];
$t52 = $l6 + 72; if ($t52 + 4 > $__hbN) __oob($t52);
$l3 = unpack('V', $__hbM, $t52)[1];
do {
$t53 = $l6 + 52; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = ((unpack('V', $__hbM, $t53)[1]) === 4294967295);
if ($t54) { break 1; }
f549(($l6 + 52) & 0xFFFFFFFF);
} while (false);
$l3 = ($l3 - $l2) & 0xFFFFFFFF;
break 3;
} while (false);
$t55 = $l6 + 72; if ($t55 + 1 > $__hbN) __oob($t55);
$t56 = $l6 + 68; $t57 = ord($__hbM[$t55]); if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
f2990(1068856, 43, ($l6 + 68) & 0xFFFFFFFF, 1068900, 1085136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2990(1068856, 43, ($l6 + 95) & 0xFFFFFFFF, 1068980, 1085152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f541(($l6 + 40) & 0xFFFFFFFF);
$t58 = $l0 + 4; $t59 = $l3; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0; $t61 = $l2; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$__hbG0 = ($l6 + 96) & 0xFFFFFFFF;
}

function f849($l0, $l1) {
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
$l11 = 0.0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
$l3 = ($l9 & 0xFFFFFFFF);
$l4 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
$t1 = ($l4 > 6);
if ($t1) { break 1; }
$l10 = $l9 & 4294967296;
$t2 = $l1 + 304; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$l9 = unpack('P', $__hbM, $t3)[1];
$l5 = ($l9 & 0xFFFFFFFF);
$l6 = ((unpack('V', $__hbM, $t2)[1]) + $l5) & 0xFFFFFFFF;
$l7 = ((__shru64($l9, 32)) & 0xFFFFFFFF);
$l8 = ($l7 - $l5) & 0xFFFFFFFF;
do {
do {
$t4 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 29) === 0);
if ($t4) { break 1; }
f850($l2, $l6, $l8, $l3, (int)(($l10 !== 0)));
break 2;
} while (false);
f851($l2, $l6, $l8, (int)(($l10 !== 0)));
} while (false);
do {
do {
$t5 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) !== 1);
if ($t6) { break 1; }
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f852(unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1], $l5, $l7);
f267($l1, $t9);
$l11 = 0.0;
break 2;
} while (false);
$t10 = $l2 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
$l11 = unpack('e', $__hbM, $t10)[1];
} while (false);
$l5 = 1;
do {
do {
do {
do {
do {
do {
$t11 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t11 === 0) { break 6; } elseif ($t11 === 1) { break 1; } elseif ($t11 === 2) { break 2; } elseif ($t11 === 3) { break 3; } elseif ($t11 === 4) { break 4; } elseif ($t11 === 5) { break 5; } elseif ($t11 === 6) { break 5; } else { break 6; }
} while (false);
$l5 = 0;
break 5;
} while (false);
$l5 = 2;
break 4;
} while (false);
$l5 = 3;
break 3;
} while (false);
$l5 = 4;
break 2;
} while (false);
$l5 = (int)((($l11 - (__ftrunc($l11))) == (0.0)));
} while (false);
f337($l1);
$t12 = $l0 + 28; $t13 = $l5; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$t14 = $l0 + 24; $t15 = 4294967295; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 20; $t17 = $l8; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 16; $t19 = $l6; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 8; $t21 = $l11; if ($t20 + 8 > $__hbN) __oob($t20);
__stb($__hbM, $t20, pack('e', $t21));
$t22 = $l0; $t23 = $l9; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2953(1067337, 40, 1069012);
throw new \RuntimeException('wasm trap: unreachable');
}

function f850($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l5 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l5;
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
$t0 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } elseif ($t0 === 4) { break 5; } else { break 1; }
} while (false);
f2953(1067337, 40, 1085264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1 = $l4;
if ($t1) { break 1; }
$t2 = ($l2 > 19);
if ($t2) { break 5; }
$l6 = 0;
do {
while (true) {
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = $l1; if ($t4 + 1 > $__hbN) __oob($t4);
$l6 = __add64((__mul64($l6, 10)), ((ord($__hbM[$t4])) & 15));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 14;
} while (false);
$t5 = ($l2 > 19);
if ($t5) { break 5; }
$l6 = 0;
do {
while (true) {
$t6 = ($l2 === 0);
if ($t6) { break 2; }
$t7 = $l1; if ($t7 + 1 > $__hbN) __oob($t7);
$l7 = ord($__hbM[$t7]);
$l6 = (($l7 === 95)) ? $l6 : (__add64((__mul64($l6, 10)), ($l7 & 15)));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 13;
} while (false);
f522(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, 2, 1085200);
$t8 = $l5 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
do {
$t10 = $l4;
if ($t10) { break 1; }
$t11 = ($l2 > 64);
if ($t11) { break 6; }
$l6 = 0;
do {
while (true) {
$t12 = ($l2 === 0);
if ($t12) { break 2; }
$t13 = $l1; if ($t13 + 1 > $__hbN) __oob($t13);
$l6 = ($l6 << (1 & 63)) | ((ord($__hbM[$t13])) & 1);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 13;
} while (false);
$t14 = ($l2 > 64);
if ($t14) { break 6; }
$l6 = 0;
do {
while (true) {
$t15 = ($l2 === 0);
if ($t15) { break 2; }
$t16 = $l1; if ($t16 + 1 > $__hbN) __oob($t16);
$l7 = ord($__hbM[$t16]);
$l6 = (($l7 === 95)) ? $l6 : (($l6 << (1 & 63)) | ($l7 & 1));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 12;
} while (false);
do {
$t17 = ($l2 > 1);
if ($t17) { break 1; }
f2967(1, $l2, 1085216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l1 + 1; if ($t18 + 1 > $__hbN) __oob($t18);
$t19 = (((ord($__hbM[$t18])) | 32) === 111);
if ($t19) { break 9; }
f522(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, 1, 1085232);
$t20 = $l5 + 20; if ($t20 + 4 > $__hbN) __oob($t20);
$l2 = unpack('V', $__hbM, $t20)[1];
$t21 = $l5 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$l1 = unpack('V', $__hbM, $t21)[1];
break 10;
} while (false);
f522(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, 2, 1085248);
$t22 = $l5 + 28; if ($t22 + 4 > $__hbN) __oob($t22);
$l1 = unpack('V', $__hbM, $t22)[1];
$t23 = $l5 + 24; if ($t23 + 4 > $__hbN) __oob($t23);
$l2 = unpack('V', $__hbM, $t23)[1];
do {
$t24 = $l4;
if ($t24) { break 1; }
$t25 = ($l1 > 16);
if ($t25) { break 6; }
$l6 = 0;
do {
while (true) {
$t26 = ($l1 === 0);
if ($t26) { break 2; }
$t27 = $l2; if ($t27 + 1 > $__hbN) __oob($t27);
$l3 = ord($__hbM[$t27]);
$l4 = $l3 & 15;
$l6 = ($l6 << (4 & 63)) | (((($l3 < 65)) ? $l4 : (($l4 + 9) & 0xFFFFFFFF)));
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 11;
} while (false);
$t28 = ($l1 > 16);
if ($t28) { break 6; }
$l3 = ($l2 + $l1) & 0xFFFFFFFF;
$l6 = 0;
while (true) {
$t29 = ($l2 === $l3);
if ($t29) { break 8; }
$t30 = $l2; if ($t30 + 1 > $__hbN) __oob($t30);
$l1 = ord($__hbM[$t30]);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l4;
$t31 = ($l1 === 95);
if ($t31) { continue 1; }
$l2 = $l1 & 15;
$l6 = ($l6 << (4 & 63)) | (((($l1 < 65)) ? $l2 : (($l2 + 9) & 0xFFFFFFFF)));
$l2 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = f1425($l1, $l2);
$l8 = $t32;
break 9;
} while (false);
f673(($l5 + 36) & 0xFFFFFFFF, $l1, $l2, 95, 1, 0);
f2580($l5, ($l5 + 36) & 0xFFFFFFFF);
$t33 = $l5; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l5 + 4; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = f1425(unpack('V', $__hbM, $t33)[1], unpack('V', $__hbM, $t34)[1]);
$l8 = $t35;
f541(($l5 + 36) & 0xFFFFFFFF);
break 8;
} while (false);
$t36 = f1424($l1, $l2);
$l8 = $t36;
break 7;
} while (false);
$t37 = f1428($l1, $l2);
$l8 = $t37;
break 6;
} while (false);
$t38 = f1422($l2, $l1);
$l8 = $t38;
break 5;
} while (false);
$t39 = f1426($l2, $l1);
$l8 = $t39;
break 4;
} while (false);
$l8 = __u64tof($l6);
break 3;
} while (false);
$l2 = ($l2 + 4294967294) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
} while (false);
do {
do {
do {
$t40 = $l4;
if ($t40) { break 1; }
$t41 = ($l2 > 21);
if ($t41) { break 2; }
$l6 = 0;
do {
while (true) {
$t42 = ($l2 === 0);
if ($t42) { break 2; }
$t43 = $l1; if ($t43 + 1 > $__hbN) __oob($t43);
$l6 = ($l6 << (3 & 63)) | ((ord($__hbM[$t43])) & 7);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 4;
} while (false);
$t44 = ($l2 > 21);
if ($t44) { break 2; }
$l6 = 0;
do {
while (true) {
$t45 = ($l2 === 0);
if ($t45) { break 2; }
$t46 = $l1; if ($t46 + 1 > $__hbN) __oob($t46);
$l7 = ord($__hbM[$t46]);
$l6 = (($l7 === 95)) ? $l6 : (($l6 << (3 & 63)) | ($l7 & 7));
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __u64tof($l6);
break 3;
} while (false);
$t47 = f1423($l1, $l2);
$l8 = $t47;
break 2;
} while (false);
$t48 = f1427($l1, $l2);
$l8 = $t48;
} while (false);
$t49 = $l0; $t50 = 0; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0 + 8; $t52 = $l8; if ($t51 + 8 > $__hbN) __oob($t51);
__stb($__hbM, $t51, pack('e', $t52));
$__hbG0 = ($l5 + 48) & 0xFFFFFFFF;
}

function f851($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$t1 = $l4 + 28; $t2 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 24; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 20; $t6 = 4294967295; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
f673(($l4 + 20) & 0xFFFFFFFF, $l1, $l2, 95, 1, 0);
} while (false);
f2580(($l4 + 8) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
$t7 = $l4 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l4 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
f3012(($l4 + 32) & 0xFFFFFFFF, unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
$l2 = 1;
do {
do {
$t9 = $l4 + 32; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) !== 1);
if ($t10) { break 1; }
$t11 = $l0 + 8; $t12 = 13; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = 1068437; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = $l4 + 40; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('e', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__stb($__hbM, $t16, pack('e', $t17));
$l2 = 0;
} while (false);
$t18 = $l0; $t19 = $l2; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
f541(($l4 + 20) & 0xFFFFFFFF);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f852($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1048773, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}

function f853($l0, $l1) {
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
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f777(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l1 + 160; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
f264($l0, $l1);
break 2;
} while (false);
$t2 = $l2 + 29; if ($t2 + 1 > $__hbN) __oob($t2);
$l3 = ord($__hbM[$t2]);
$t3 = $l2 + 28; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
$t4 = $l1 + 304; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1 + 308; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 288; if ($t6 + 8 > $__hbN) __oob($t6);
$l17 = unpack('P', $__hbM, $t6)[1];
$l5 = ($l17 & 0xFFFFFFFF);
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$t7 = $l2 + 24; if ($t7 + 4 > $__hbN) __oob($t7);
$l7 = unpack('V', $__hbM, $t7)[1];
f757(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], $l6, $l7, 1069028);
$t8 = $l2 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
$t10 = $l1 + 304; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l1 + 308; if ($t11 + 4 > $__hbN) __oob($t11);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = ((__shru64($l17, 32)) & 0xFFFFFFFF);
f757(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1], $l10, $l11, 1069044);
$t12 = $l1 + 304; if ($t12 + 4 > $__hbN) __oob($t12);
$l12 = unpack('V', $__hbM, $t12)[1];
$t13 = $l1 + 288; if ($t13 + 8 > $__hbN) __oob($t13);
$l18 = unpack('P', $__hbM, $t13)[1];
$t14 = $l2 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l13 = unpack('V', $__hbM, $t14)[1];
$t15 = $l2 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l14 = unpack('V', $__hbM, $t15)[1];
f337($l1);
$l7 = ($l18 & 0xFFFFFFFF);
$l15 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
$l16 = 0;
do {
$t16 = $l3 & 1;
if ($t16) { break 1; }
$t17 = $l1 + 356; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = (((ord($__hbM[$t17])) & 1) === 0);
if ($t18) { break 1; }
$t19 = f841($l1, $l6, $l9, $l8, $l10, $l14, $l13);
$l16 = $t19;
} while (false);
$l3 = ($l12 + $l7) & 0xFFFFFFFF;
$l7 = ($l15 - $l7) & 0xFFFFFFFF;
do {
$t20 = (($l4 & 144) !== 144);
if ($t20) { break 1; }
$t21 = f854($l5, $l11);
f306(($l1 + 320) & 0xFFFFFFFF, $t21);
} while (false);
$t22 = $l0 + 32; $t23 = 4294967295; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 28; $t25 = $l7; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 24; $t27 = $l3; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 20; $t29 = $l4; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$t30 = $l0 + 16; $t31 = $l16; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 12; $t33 = $l8; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 8; $t35 = $l9; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = $l17; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f854($l0, $l1) {
$t0 = f509(1074964, 4, 1074968, 75);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1075043, 44);
return $t2;
}

function f855($l0, $l1) {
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
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f856(($l2 + 44) & 0xFFFFFFFF, $l1, 27);
$t1 = f334($l1, 101);
$l4 = $t1;
$t2 = $l1 + 296; if ($t2 + 8 > $__hbN) __oob($t2);
$l14 = unpack('P', $__hbM, $t2)[1];
do {
do {
do {
do {
do {
$t3 = $l4;
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l15 = unpack('P', $__hbM, $t4)[1];
$l5 = 0;
$t5 = $l2 + 71; $t6 = 0; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
f857(($l2 + 32) & 0xFFFFFFFF, $l1);
$l6 = ($l15 & 0xFFFFFFFF);
$t7 = $l2 + 32; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = $l2 + 36; if ($t8 + 4 > $__hbN) __oob($t8);
f858(($l2 + 24) & 0xFFFFFFFF, $l1, $l6, ord($__hbM[$t7]), unpack('V', $__hbM, $t8)[1], ($l2 + 71) & 0xFFFFFFFF, 0);
$t9 = $l2 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = unpack('V', $__hbM, $t9)[1];
do {
do {
$t10 = $l2 + 24; if ($t10 + 1 > $__hbN) __oob($t10);
$l7 = ord($__hbM[$t10]);
$t11 = ($l7 === 38);
if ($t11) { break 1; }
$l8 = $l4;
break 2;
} while (false);
$t12 = $l4 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
$t13 = $l4 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$l8 = unpack('V', $__hbM, $t13)[1];
$t14 = $l4 + 8; if ($t14 + 1 > $__hbN) __oob($t14);
$l7 = ord($__hbM[$t14]);
} while (false);
$t15 = $l1 + 288; if ($t15 + 8 > $__hbN) __oob($t15);
$l15 = unpack('P', $__hbM, $t15)[1];
do {
$t16 = $l1 + 296; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = (((((unpack('P', $__hbM, $t16)[1]) & 0xFFFFFFFF)) & 255) === 129);
if ($t17) { break 1; }
$l4 = ($l14 & 0xFFFFFFFF);
do {
do {
$t18 = f334($l1, 110);
$t19 = $t18;
if ($t19) { break 1; }
$t20 = $l1 + 544; if ($t20 + 4 > $__hbN) __oob($t20);
$l9 = unpack('V', $__hbM, $t20)[1];
$l10 = 0;
$l11 = 4;
$l12 = 0;
break 2;
} while (false);
$t21 = $l1 + 553; if ($t21 + 1 > $__hbN) __oob($t21);
$l9 = ord($__hbM[$t21]);
$t22 = $l1 + 553; $t23 = $l9 | 1; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
f308(($l2 + 72) & 0xFFFFFFFF, $l1, 133, 100, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$t24 = $l1 + 553; $t25 = $l9; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
$t26 = $l2 + 72; if ($t26 + 4 > $__hbN) __oob($t26);
$l11 = unpack('V', $__hbM, $t26)[1];
$t27 = $l2 + 76; if ($t27 + 4 > $__hbN) __oob($t27);
$l10 = unpack('V', $__hbM, $t27)[1];
$t28 = $l2 + 80; if ($t28 + 4 > $__hbN) __oob($t28);
$l12 = unpack('V', $__hbM, $t28)[1];
$t29 = $l2 + 84; if ($t29 + 4 > $__hbN) __oob($t29);
$l9 = unpack('V', $__hbM, $t29)[1];
f283($l1, 133);
} while (false);
$t30 = (($l4 & 255) !== 24);
if ($t30) { break 4; }
$t31 = (($l7 & 255) === 20);
if ($t31) { break 3; }
break 4;
} while (false);
$t32 = f859(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
f271(($l2 + 16) & 0xFFFFFFFF, $l1, $t32);
$t33 = $l2 + 20; if ($t33 + 4 > $__hbN) __oob($t33);
$l1 = unpack('V', $__hbM, $t33)[1];
$t34 = $l2 + 16; if ($t34 + 1 > $__hbN) __oob($t34);
$l4 = ord($__hbM[$t34]);
break 4;
} while (false);
do {
$t35 = (((($l14 & 0xFFFFFFFF)) & 255) === 45);
if ($t35) { break 1; }
f337($l1);
$t36 = $l1 + 548; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = f860($l3, unpack('V', $__hbM, $t36)[1]);
f271(($l2 + 8) & 0xFFFFFFFF, $l1, $t37);
$t38 = $l2 + 12; if ($t38 + 4 > $__hbN) __oob($t38);
$l1 = unpack('V', $__hbM, $t38)[1];
$t39 = $l2 + 8; if ($t39 + 1 > $__hbN) __oob($t39);
$l4 = ord($__hbM[$t39]);
break 4;
} while (false);
f856(($l2 + 72) & 0xFFFFFFFF, $l1, 45);
$t40 = $l1 + 544; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l1 + 548; if ($t41 + 4 > $__hbN) __oob($t41);
f822($l2, unpack('V', $__hbM, $t40)[1], $l3, unpack('V', $__hbM, $t41)[1], ($l2 + 44) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t42 = $l2 + 4; if ($t42 + 4 > $__hbN) __oob($t42);
$l1 = unpack('V', $__hbM, $t42)[1];
$l4 = 8;
break 3;
} while (false);
$t43 = $l1 + 548; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = f861($l6, unpack('V', $__hbM, $t43)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t44);
} while (false);
$t45 = $l1 + 548; if ($t45 + 4 > $__hbN) __oob($t45);
$l6 = unpack('V', $__hbM, $t45)[1];
do {
$t46 = $l2 + 71; if ($t46 + 1 > $__hbN) __oob($t46);
$t47 = ((ord($__hbM[$t46])) === 0);
if ($t47) { break 1; }
$t48 = f862($l3, $l6);
f306(($l1 + 320) & 0xFFFFFFFF, $t48);
} while (false);
do {
do {
$t49 = $l1 + 544; if ($t49 + 4 > $__hbN) __oob($t49);
$l13 = unpack('V', $__hbM, $t49)[1];
$t50 = $l13 + 8; if ($t50 + 4 > $__hbN) __oob($t50);
$l4 = unpack('V', $__hbM, $t50)[1];
$t51 = $l4 + 16; if ($t51 + 4 > $__hbN) __oob($t51);
$l1 = unpack('V', $__hbM, $t51)[1];
$t52 = ($l1 < 44);
if ($t52) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t53 = $l4; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = ($l1 < (unpack('V', $__hbM, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l4 + 16; $t56 = $l1; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
$t57 = f2853($l13, 4, 44);
$l1 = $t57;
$t58 = ($l1 === 0);
if ($t58) { break 3; }
} while (false);
$t59 = $l1 + 40; $t60 = 0; if ($t59 + 1 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255);
$t61 = $l1 + 36; $t62 = 4294967295; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 32; $t64 = $l9; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 28; $t66 = $l12; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 24; $t68 = $l10; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 20; $t70 = $l11; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1 + 16; $t72 = $l5; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 12; $t74 = $l8; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1 + 8; $t76 = $l7; if ($t75 + 1 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255);
$t77 = $l1 + 4; $t78 = $l6; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l1; $t80 = $l3; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
$l4 = 22;
} while (false);
$t81 = $l0 + 4; $t82 = $l1; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0; $t84 = $l4; if ($t83 + 1 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f856($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
f863(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$t0 = $l0 + 20; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 12; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l0; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l3 + 20; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l3 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 16; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f857($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 176) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = f895($l1);
$l3 = $t0;
$t1 = $l1 + 288; if ($t1 + 8 > $__hbN) __oob($t1);
$l5 = unpack('P', $__hbM, $t1)[1];
do {
do {
do {
do {
$t2 = $l3;
if ($t2) { break 1; }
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
$t3 = $l1 + 296; if ($t3 + 8 > $__hbN) __oob($t3);
$l4 = ((unpack('P', $__hbM, $t3)[1]) & 0xFFFFFFFF);
$l3 = $l4 & 255;
$t4 = ($l3 + 4294967272) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 15; } elseif ($t4 === 2) { break 15; } elseif ($t4 === 3) { break 3; } elseif ($t4 === 4) { break 15; } elseif ($t4 === 5) { break 4; } elseif ($t4 === 6) { break 15; } elseif ($t4 === 7) { break 5; } else { break 1; }
} while (false);
do {
$t5 = ($l3 + 4294967188) & 0xFFFFFFFF;
if ($t5 === 0) { break 6; } elseif ($t5 === 1) { break 7; } elseif ($t5 === 2) { break 8; } elseif ($t5 === 3) { break 15; } elseif ($t5 === 4) { break 15; } elseif ($t5 === 5) { break 15; } elseif ($t5 === 6) { break 15; } elseif ($t5 === 7) { break 15; } elseif ($t5 === 8) { break 15; } elseif ($t5 === 9) { break 12; } else { break 1; }
} while (false);
do {
$t6 = ($l3 + 4294967134) & 0xFFFFFFFF;
if ($t6 === 0) { break 10; } elseif ($t6 === 1) { break 10; } elseif ($t6 === 2) { break 15; } elseif ($t6 === 3) { break 15; } elseif ($t6 === 4) { break 15; } elseif ($t6 === 5) { break 15; } elseif ($t6 === 6) { break 11; } else { break 1; }
} while (false);
$t7 = ((($l3 + 4294967155) & 0xFFFFFFFF) < 2);
if ($t7) { break 8; }
do {
do {
$t8 = ($l3 === 4);
if ($t8) { break 1; }
$t9 = ($l3 === 9);
if ($t9) { break 2; }
break 16;
} while (false);
f896(($l2 + 32) & 0xFFFFFFFF, $l1);
$l3 = 7;
$t10 = $l2 + 36; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
break 16;
} while (false);
$t11 = $l2 + 156; $t12 = 0; if ($t11 + 2 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255);
$t13 = $l2 + 140; $t14 = 0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 132; $t16 = 0; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 124; $t18 = 4; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1 + 544; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l2 + 136; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
f897(($l2 + 40) & 0xFFFFFFFF, $l1, ($l5 & 0xFFFFFFFF), ($l2 + 140) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF);
$t22 = $l2 + 44; if ($t22 + 4 > $__hbN) __oob($t22);
$l1 = unpack('V', $__hbM, $t22)[1];
$l3 = 17;
break 15;
} while (false);
f898(($l2 + 48) & 0xFFFFFFFF, $l1);
$t23 = $l2 + 52; if ($t23 + 4 > $__hbN) __oob($t23);
$l1 = unpack('V', $__hbM, $t23)[1];
$t24 = $l2 + 48; if ($t24 + 1 > $__hbN) __oob($t24);
$l3 = ord($__hbM[$t24]);
break 14;
} while (false);
f855(($l2 + 56) & 0xFFFFFFFF, $l1);
$t25 = $l2 + 60; if ($t25 + 4 > $__hbN) __oob($t25);
$l1 = unpack('V', $__hbM, $t25)[1];
$t26 = $l2 + 56; if ($t26 + 1 > $__hbN) __oob($t26);
$l3 = ord($__hbM[$t26]);
break 13;
} while (false);
f832(($l2 + 64) & 0xFFFFFFFF, $l1);
$l3 = 9;
$t27 = $l2 + 68; if ($t27 + 4 > $__hbN) __oob($t27);
$l1 = unpack('V', $__hbM, $t27)[1];
break 12;
} while (false);
f869(($l2 + 72) & 0xFFFFFFFF, $l1);
$l3 = 27;
$t28 = $l2 + 76; if ($t28 + 4 > $__hbN) __oob($t28);
$l1 = unpack('V', $__hbM, $t28)[1];
break 11;
} while (false);
f870(($l2 + 80) & 0xFFFFFFFF, $l1);
$l3 = 10;
$t29 = $l2 + 84; if ($t29 + 4 > $__hbN) __oob($t29);
$l1 = unpack('V', $__hbM, $t29)[1];
break 10;
} while (false);
$l3 = 23;
$t30 = f899($l1);
$l1 = $t30;
break 9;
} while (false);
f900(($l2 + 88) & 0xFFFFFFFF, $l1);
$t31 = $l2 + 92; if ($t31 + 4 > $__hbN) __oob($t31);
$l1 = unpack('V', $__hbM, $t31)[1];
$t32 = $l2 + 88; if ($t32 + 1 > $__hbN) __oob($t32);
$l3 = ord($__hbM[$t32]);
break 8;
} while (false);
f853(($l2 + 140) & 0xFFFFFFFF, $l1);
do {
do {
$t33 = $l1 + 544; if ($t33 + 4 > $__hbN) __oob($t33);
$l4 = unpack('V', $__hbM, $t33)[1];
$t34 = $l4 + 8; if ($t34 + 4 > $__hbN) __oob($t34);
$l3 = unpack('V', $__hbM, $t34)[1];
$t35 = $l3 + 16; if ($t35 + 4 > $__hbN) __oob($t35);
$l1 = unpack('V', $__hbM, $t35)[1];
$t36 = ($l1 < 36);
if ($t36) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t37 = $l3; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = ($l1 < (unpack('V', $__hbM, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l3 + 16; $t40 = $l1; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
break 2;
} while (false);
$t41 = f2853($l4, 4, 36);
$l1 = $t41;
$t42 = ($l1 === 0);
if ($t42) { break 6; }
} while (false);
__copy($__hbM, $l1, ($l2 + 140) & 0xFFFFFFFF, 36);
$l3 = 4;
break 7;
} while (false);
f901(($l2 + 104) & 0xFFFFFFFF, $l1, 0);
$l3 = 6;
$t43 = $l2 + 108; if ($t43 + 4 > $__hbN) __oob($t43);
$l1 = unpack('V', $__hbM, $t43)[1];
break 6;
} while (false);
f902(($l2 + 112) & 0xFFFFFFFF, $l1);
$t44 = $l2 + 116; if ($t44 + 4 > $__hbN) __oob($t44);
$l1 = unpack('V', $__hbM, $t44)[1];
$t45 = $l2 + 112; if ($t45 + 1 > $__hbN) __oob($t45);
$l3 = ord($__hbM[$t45]);
break 5;
} while (false);
$t46 = $l1 + 359; if ($t46 + 1 > $__hbN) __oob($t46);
$t47 = ((ord($__hbM[$t46])) === 0);
if ($t47) { break 3; }
f903(($l2 + 96) & 0xFFFFFFFF, $l1);
$l3 = 39;
$t48 = $l2 + 100; if ($t48 + 4 > $__hbN) __oob($t48);
$l1 = unpack('V', $__hbM, $t48)[1];
break 4;
} while (false);
$t49 = f334($l1, 39);
f904(($l2 + 8) & 0xFFFFFFFF, $l1, ($l5 & 0xFFFFFFFF), $t49);
$l3 = 19;
$t50 = $l2 + 12; if ($t50 + 4 > $__hbN) __oob($t50);
$l1 = unpack('V', $__hbM, $t50)[1];
break 3;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t51 = f905($l4);
$t52 = $t51;
if ($t52) { break 1; }
f896(($l2 + 24) & 0xFFFFFFFF, $l1);
$l3 = 7;
$t53 = $l2 + 28; if ($t53 + 4 > $__hbN) __oob($t53);
$l1 = unpack('V', $__hbM, $t53)[1];
break 2;
} while (false);
f894(($l2 + 16) & 0xFFFFFFFF, $l1);
$t54 = $l2 + 20; if ($t54 + 4 > $__hbN) __oob($t54);
$l1 = unpack('V', $__hbM, $t54)[1];
$t55 = $l2 + 16; if ($t55 + 1 > $__hbN) __oob($t55);
$l3 = ord($__hbM[$t55]);
} while (false);
$t56 = $l0; $t57 = $l3; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
$t58 = $l0 + 4; $t59 = $l1; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$__hbG0 = ($l2 + 176) & 0xFFFFFFFF;
}

