<?php
namespace AstroValidation;
function f0($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 255);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l1 + 8; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = f146(($l1 + 8) & 0xFFFFFFFF);
$l2 = $t5;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f1($l0, $l1) {
global $__hbM, $__hbN;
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
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 < 2);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$l4 = ($l3 + 28) & 0xFFFFFFFF;
$l5 = 1;
while (true) {
$t3 = ($l2 === $l5);
if ($t3) { break 2; }
do {
do {
$t4 = $l4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (($l4 + 4294967276) & 0xFFFFFFFF); if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t4)[1]) !== (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 1; }
$t7 = (($l4 + 4) & 0xFFFFFFFF); if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = (($l4 + 4294967280) & 0xFFFFFFFF); if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t7)[1]) !== (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 1; }
$l6 = $l5;
break 2;
} while (false);
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
while (true) {
$l4 = ($l3 + (__mul32($l6, 20))) & 0xFFFFFFFF;
$l7 = ($l3 + (__mul32($l5, 20))) & 0xFFFFFFFF;
$l8 = ($l7 + 4294967288) & 0xFFFFFFFF;
$l9 = ($l7 + 4294967284) & 0xFFFFFFFF;
while (true) {
do {
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t10 = ($l6 < $l2);
if ($t10) { break 1; }
$t11 = $l0 + 8; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 4;
} while (false);
$l10 = ($l4 + 20) & 0xFFFFFFFF;
do {
$t13 = (($l4 + 28) & 0xFFFFFFFF); if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l9; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t13)[1]) !== (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
$l11 = ($l4 + 32) & 0xFFFFFFFF;
$l4 = $l10;
$t16 = $l11; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l8; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ((unpack('V', $__hbM, $t16)[1]) === (unpack('V', $__hbM, $t17)[1]));
if ($t18) { continue 2; }
} while (false);
break;
}
$t19 = $l10 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l7 + 16; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l10 + 8; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l7 + 8; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l10; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l7; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f3($l0, (((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (2 & 31));
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f4($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f3($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2835($l0, $l2, $l1, 4, 40);
} while (false);
}

function f4($l0, $l1) {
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
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
do {
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l5 === $l6);
if ($t4) { break 1; }
$t5 = $l0 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
$t6 = $l0 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = ((unpack('V', $__hbM, $t7)[1]) + (__mul32($l3, 40))) & 0xFFFFFFFF;
$l9 = (($l6 - $l5) & 0xFFFFFFFF) >> (2 & 31);
$l3 = ($l3 + $l9) & 0xFFFFFFFF;
while (true) {
$t8 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = unpack('V', $__hbM, $t8)[1];
$t9 = $l0 + 84; if ($t9 + 1 > $__hbN) __oob($t9);
$l10 = ((ord($__hbM[$t9])) << (3 & 31)) & 0xFFFFFFFF;
$l11 = 1;
$l6 = 0;
do {
do {
$t10 = $l0 + 24; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) !== 4294967294);
if ($t11) { break 1; }
$l12 = 0;
$l13 = 0;
break 2;
} while (false);
f106(($l2 + 12) & 0xFFFFFFFF, ($l0 + 24) & 0xFFFFFFFF);
$l12 = 0;
$l13 = 0;
$t12 = $l2 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l14 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l14 === 4294967295);
if ($t13) { break 1; }
$t14 = $l2 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
$l12 = unpack('V', $__hbM, $t14)[1];
$t15 = $l2 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$l11 = unpack('V', $__hbM, $t15)[1];
$l13 = $l14;
} while (false);
$l15 = 259 >> ($l10 & 31);
$l10 = 4;
do {
do {
$t16 = $l0 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ((unpack('V', $__hbM, $t16)[1]) !== 4294967295);
if ($t17) { break 1; }
$l14 = 0;
break 2;
} while (false);
$t18 = $l2 + 24; $t19 = $l7; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 20; $t21 = $l8; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 16; if ($t22 + 4 > $__hbN) __oob($t22);
$l14 = unpack('V', $__hbM, $t22)[1];
$t23 = $l2 + 12; $t24 = $l14; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 20; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l2 + 16; $t27 = ($l14 + (__mul32((unpack('V', $__hbM, $t25)[1]), 24))) & 0xFFFFFFFF; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
f107(($l2 + 52) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$l14 = 0;
$t28 = $l2 + 52; if ($t28 + 4 > $__hbN) __oob($t28);
$l16 = unpack('V', $__hbM, $t28)[1];
$t29 = ($l16 === 4294967295);
if ($t29) { break 1; }
$t30 = $l2 + 60; if ($t30 + 4 > $__hbN) __oob($t30);
$l6 = unpack('V', $__hbM, $t30)[1];
$t31 = $l2 + 56; if ($t31 + 4 > $__hbN) __oob($t31);
$l10 = unpack('V', $__hbM, $t31)[1];
$l14 = $l16;
} while (false);
f106(($l2 + 12) & 0xFFFFFFFF, $l0);
$t32 = $l2 + 44; $t33 = $l6; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 40; $t35 = $l10; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 36; $t37 = $l14; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 32; $t39 = $l12; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 28; $t41 = $l11; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 24; $t43 = $l13; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l2 + 48; $t45 = $l15; if ($t44 + 1 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255);
__copy($__hbM, $l1, ($l2 + 12) & 0xFFFFFFFF, 40);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 40) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t46 = $l9;
if ($t46) { continue 1; }
break;
}
} while (false);
$t47 = $l4; $t48 = $l3; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f5($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f6($l0, __divu((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 24));
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f7($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f6($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2835($l0, $l2, $l1, 4, 28);
} while (false);
}

function f7($l0, $l1) {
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
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
do {
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l5 === $l6);
if ($t4) { break 1; }
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
$t6 = $l0 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = unpack('V', $__hbM, $t6)[1];
$t7 = $l0 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = ($l8 + (unpack('V', $__hbM, $t7)[1])) & 0xFFFFFFFF;
$l10 = __divu((($l6 - $l5) & 0xFFFFFFFF), 24);
$l11 = 0;
while (true) {
$l0 = ($l5 + (__mul32($l11, 24))) & 0xFFFFFFFF;
f2813(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 1; }
$t10 = $l2 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
f108(($l2 + 20) & 0xFFFFFFFF, $l1, unpack('V', $__hbM, $t10)[1]);
break 2;
} while (false);
$t11 = $l2 + 20; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$l12 = 1;
$l1 = 0;
$t13 = f2814($l0);
$l13 = $t13;
$t14 = f2814($l0);
$l14 = $t14;
$t15 = f2812($l0);
$l15 = $t15;
$l0 = $l8;
$l16 = 0;
do {
while (true) {
$t16 = ($l0 === $l9);
if ($t16) { break 2; }
do {
do {
$t17 = $l0; if ($t17 + 1 > $__hbN) __oob($t17);
$l17 = __s8_32(ord($__hbM[$t17]));
$t18 = (__s32($l17) <= __s32(4294967295));
if ($t18) { break 1; }
$l6 = ($l0 + 1) & 0xFFFFFFFF;
$l17 = $l17 & 255;
break 2;
} while (false);
$t19 = $l0 + 1; if ($t19 + 1 > $__hbN) __oob($t19);
$l6 = (ord($__hbM[$t19])) & 63;
$l18 = $l17 & 31;
do {
$t20 = ($l17 > 4294967263);
if ($t20) { break 1; }
$l17 = (($l18 << (6 & 31)) & 0xFFFFFFFF) | $l6;
$l6 = ($l0 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$t21 = $l0 + 2; if ($t21 + 1 > $__hbN) __oob($t21);
$l6 = (($l6 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__hbM[$t21])) & 63);
do {
$t22 = ($l17 >= 4294967280);
if ($t22) { break 1; }
$l17 = $l6 | (($l18 << (12 & 31)) & 0xFFFFFFFF);
$l6 = ($l0 + 3) & 0xFFFFFFFF;
break 2;
} while (false);
$t23 = $l0 + 3; if ($t23 + 1 > $__hbN) __oob($t23);
$l17 = ((($l6 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__hbM[$t23])) & 63)) | ((($l18 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
$l6 = ($l0 + 4) & 0xFFFFFFFF;
} while (false);
$t24 = ($l1 >= $l13);
if ($t24) { break 2; }
$l17 = (int)(($l17 === 10));
$l16 = ($l17) ? 0 : (($l16 + 1) & 0xFFFFFFFF);
$l12 = ($l12 + $l17) & 0xFFFFFFFF;
$l1 = ((($l1 - $l0) & 0xFFFFFFFF) + $l6) & 0xFFFFFFFF;
$l0 = $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l7 + (__mul32($l3, 28))) & 0xFFFFFFFF;
$t25 = $l2 + 28; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 20; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$t31 = $l0 + 24; $t32 = $l16; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 20; $t34 = $l12; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 16; $t36 = ($l15 + $l14) & 0xFFFFFFFF; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0 + 12; $t38 = $l13; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t39 = ($l11 !== $l10);
if ($t39) { continue 1; }
break;
}
} while (false);
$t40 = $l4; $t41 = $l3; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f8($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f9($l0, (((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (4 & 31));
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f10($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f9($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2835($l0, $l2, $l1, 4, 20);
} while (false);
}

function f10($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
do {
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l5 === $l6);
if ($t4) { break 1; }
$t5 = $l0 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
$t6 = $l0 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l0 = ((unpack('V', $__hbM, $t7)[1]) + (__mul32($l3, 20))) & 0xFFFFFFFF;
$l1 = (($l6 - $l5) & 0xFFFFFFFF) >> (4 & 31);
$l3 = ($l3 + $l1) & 0xFFFFFFFF;
while (true) {
f109(($l2 + 12) & 0xFFFFFFFF, $l5, $l8, $l7);
$t8 = $l2 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 16; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 20; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l2 + 12; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l0; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l0 = ($l0 + 20) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t17 = $l1;
if ($t17) { continue 1; }
break;
}
} while (false);
$t18 = $l4; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f11($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
f178($l0, __divu((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 40));
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f12($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f12($l0, $l1) {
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
$l2 = ($__hbG0 - 192) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l4 = ((unpack('V', $__hbM, $t0)[1]) + (__mul32($l3, 24))) & 0xFFFFFFFF;
$l5 = ($l2 + 52) & 0xFFFFFFFF;
$l6 = ($l2 + 76) & 0xFFFFFFFF;
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l8 = unpack('V', $__hbM, $t3)[1];
do {
do {
do {
do {
do {
while (true) {
$t4 = ($l7 === $l8);
if ($t4) { break 2; }
__copy($__hbM, ($l2 + 8) & 0xFFFFFFFF, $l7, 40);
__copy($__hbM, ($l2 + 64) & 0xFFFFFFFF, $l7, 40);
$t5 = $l2 + 112; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 104; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f108(($l2 + 180) & 0xFFFFFFFF, 1064746, 8);
$t9 = $l2 + 100; if ($t9 + 1 > $__hbN) __oob($t9);
$l9 = ord($__hbM[$t9]);
$t10 = $l9 + 1065104; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = $l2 + 120; $t12 = ord($__hbM[$t10]); if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = (($l9 << (2 & 31)) & 0xFFFFFFFF) + 1065088; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l2 + 116; $t15 = unpack('V', $__hbM, $t13)[1]; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
f23(($l2 + 152) & 0xFFFFFFFF, ($l2 + 116) & 0xFFFFFFFF);
$t16 = $l2 + 152; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = ((ord($__hbM[$t16])) === 255);
if ($t17) { break 3; }
$t18 = $l2 + 168; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 144; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l2 + 160; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l2 + 136; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l2 + 152; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l2 + 128; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f195(($l2 + 152) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
f25(($l2 + 152) & 0xFFFFFFFF);
f108(($l2 + 180) & 0xFFFFFFFF, 1064708, 4);
f20(($l2 + 152) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t27 = $l2 + 152; if ($t27 + 1 > $__hbN) __oob($t27);
$t28 = ((ord($__hbM[$t27])) === 255);
if ($t28) { break 4; }
$t29 = $l2 + 168; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l2 + 144; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l2 + 160; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l2 + 136; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l2 + 152; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l2 + 128; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
f195(($l2 + 152) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
f25(($l2 + 152) & 0xFFFFFFFF);
f108(($l2 + 180) & 0xFFFFFFFF, 1064795, 4);
f20(($l2 + 152) & 0xFFFFFFFF, $l6);
$t38 = $l2 + 152; if ($t38 + 1 > $__hbN) __oob($t38);
$t39 = ((ord($__hbM[$t38])) === 255);
if ($t39) { break 5; }
$t40 = $l2 + 168; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l2 + 144; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l2 + 160; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l2 + 136; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l2 + 152; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l2 + 128; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
f195(($l2 + 152) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
f25(($l2 + 152) & 0xFFFFFFFF);
f108(($l2 + 116) & 0xFFFFFFFF, 1064799, 6);
$t49 = $l2 + 92; if ($t49 + 4 > $__hbN) __oob($t49);
$l9 = unpack('V', $__hbM, $t49)[1];
$t50 = $l2 + 96; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = $l2 + 164; $t52 = ($l9 + (__mul32((unpack('V', $__hbM, $t50)[1]), 28))) & 0xFFFFFFFF; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l2 + 88; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l2 + 160; $t55 = unpack('V', $__hbM, $t53)[1]; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 156; $t57 = $l9; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 152; $t59 = $l9; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
f116(($l2 + 180) & 0xFFFFFFFF, ($l2 + 152) & 0xFFFFFFFF);
f18(($l2 + 152) & 0xFFFFFFFF, ($l2 + 180) & 0xFFFFFFFF);
$t60 = $l2 + 152; if ($t60 + 1 > $__hbN) __oob($t60);
$t61 = ((ord($__hbM[$t60])) === 255);
if ($t61) { break 6; }
$l7 = ($l7 + 40) & 0xFFFFFFFF;
$t62 = $l2 + 168; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l2 + 144; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
$t65 = $l2 + 160; if ($t65 + 8 > $__hbN) __oob($t65);
$t66 = $l2 + 136; $t67 = unpack('P', $__hbM, $t65)[1]; if ($t66 + 8 > $__hbN) __oob($t66);
__st64($__hbM, $t66, $t67);
$t68 = $l2 + 152; if ($t68 + 8 > $__hbN) __oob($t68);
$t69 = $l2 + 128; $t70 = unpack('P', $__hbM, $t68)[1]; if ($t69 + 8 > $__hbN) __oob($t69);
__st64($__hbM, $t69, $t70);
f195(($l2 + 152) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, ($l2 + 116) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
f25(($l2 + 152) & 0xFFFFFFFF);
f27(($l2 + 180) & 0xFFFFFFFF);
$t71 = $l2 + 112; if ($t71 + 4 > $__hbN) __oob($t71);
$t72 = $l5 + 8; $t73 = unpack('V', $__hbM, $t71)[1]; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 104; if ($t74 + 8 > $__hbN) __oob($t74);
$t75 = $l5; $t76 = unpack('P', $__hbM, $t74)[1]; if ($t75 + 8 > $__hbN) __oob($t75);
__st64($__hbM, $t75, $t76);
f26(($l2 + 64) & 0xFFFFFFFF);
f26($l6);
$t77 = $l4; $t78 = 5; if ($t77 + 1 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255);
$t79 = $l2 + 49; if ($t79 + 8 > $__hbN) __oob($t79);
$t80 = (($l4 + 1) & 0xFFFFFFFF); $t81 = unpack('P', $__hbM, $t79)[1]; if ($t80 + 8 > $__hbN) __oob($t80);
__st64($__hbM, $t80, $t81);
$t82 = $l2 + 56; if ($t82 + 8 > $__hbN) __oob($t82);
$t83 = (($l4 + 8) & 0xFFFFFFFF); $t84 = unpack('P', $__hbM, $t82)[1]; if ($t83 + 8 > $__hbN) __oob($t83);
__st64($__hbM, $t83, $t84);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t85 = $l0 + 8; if ($t85 + 4 > $__hbN) __oob($t85);
$l7 = unpack('V', $__hbM, $t85)[1];
$t86 = $l0; if ($t86 + 4 > $__hbN) __oob($t86);
$t87 = $l2 + 68; $t88 = unpack('V', $__hbM, $t86)[1]; if ($t87 + 4 > $__hbN) __oob($t87);
$__hbM[$t87] = chr($t88 & 255); $__hbM[$t87 + 1] = chr(($t88 >> 8) & 255); $__hbM[$t87 + 2] = chr(($t88 >> 16) & 255); $__hbM[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l2 + 64; $t90 = $l7; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
f117(($l2 + 64) & 0xFFFFFFFF);
$t91 = $l1; if ($t91 + 4 > $__hbN) __oob($t91);
$t92 = (unpack('V', $__hbM, $t91)[1]); $t93 = $l3; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$__hbG0 = ($l2 + 192) & 0xFFFFFFFF;
return;
} while (false);
$t94 = $l2 + 156; if ($t94 + 4 > $__hbN) __oob($t94);
$t95 = $l2 + 128; $t96 = unpack('V', $__hbM, $t94)[1]; if ($t95 + 4 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255); $__hbM[$t95 + 1] = chr(($t96 >> 8) & 255); $__hbM[$t95 + 2] = chr(($t96 >> 16) & 255); $__hbM[$t95 + 3] = chr(($t96 >> 24) & 255);
f2990(1064852, 43, ($l2 + 128) & 0xFFFFFFFF, 1064836, 1064756);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t97 = $l2 + 156; if ($t97 + 4 > $__hbN) __oob($t97);
$t98 = $l2 + 128; $t99 = unpack('V', $__hbM, $t97)[1]; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
f2990(1064852, 43, ($l2 + 128) & 0xFFFFFFFF, 1064836, 1064756);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t100 = $l2 + 156; if ($t100 + 4 > $__hbN) __oob($t100);
$t101 = $l2 + 128; $t102 = unpack('V', $__hbM, $t100)[1]; if ($t101 + 4 > $__hbN) __oob($t101);
$__hbM[$t101] = chr($t102 & 255); $__hbM[$t101 + 1] = chr(($t102 >> 8) & 255); $__hbM[$t101 + 2] = chr(($t102 >> 16) & 255); $__hbM[$t101 + 3] = chr(($t102 >> 24) & 255);
f2990(1064852, 43, ($l2 + 128) & 0xFFFFFFFF, 1064836, 1064756);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t103 = $l2 + 156; if ($t103 + 4 > $__hbN) __oob($t103);
$t104 = $l2 + 128; $t105 = unpack('V', $__hbM, $t103)[1]; if ($t104 + 4 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255); $__hbM[$t104 + 1] = chr(($t105 >> 8) & 255); $__hbM[$t104 + 2] = chr(($t105 >> 16) & 255); $__hbM[$t104 + 3] = chr(($t105 >> 24) & 255);
f2990(1064852, 43, ($l2 + 128) & 0xFFFFFFFF, 1064836, 1064756);
throw new \RuntimeException('wasm trap: unreachable');
}

function f13($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
f178($l0, __divu((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 28));
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f14($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f14($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 160) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l4 = ((unpack('V', $__hbM, $t0)[1]) + (__mul32($l3, 24))) & 0xFFFFFFFF;
$l5 = ((($l2 + 41) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
do {
do {
while (true) {
$t4 = ($l6 === $l7);
if ($t4) { break 2; }
$t5 = $l6 + 24; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l2 + 32; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l6 + 16; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l2 + 24; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l6 + 8; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l2 + 16; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l6; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l2 + 8; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l6 + 24; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l2 + 80; $t19 = unpack('V', $__hbM, $t17)[1]; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l6 + 16; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l2 + 72; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l6 + 8; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l2 + 64; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l6; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l2 + 56; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l2 + 92; $t30 = 0; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 84; $t32 = 0; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
f108(($l2 + 124) & 0xFFFFFFFF, 1064708, 4);
f19(($l2 + 136) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t33 = $l2 + 136; if ($t33 + 1 > $__hbN) __oob($t33);
$t34 = ((ord($__hbM[$t33])) === 255);
if ($t34) { break 3; }
$t35 = $l2 + 152; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l2 + 112; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = $l2 + 144; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l2 + 104; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l2 + 136; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l2 + 96; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
f195(($l2 + 136) & 0xFFFFFFFF, ($l2 + 84) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
f25(($l2 + 136) & 0xFFFFFFFF);
f108(($l2 + 124) & 0xFFFFFFFF, 1064728, 5);
$t44 = $l2 + 68; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l2 + 152; $t46 = unpack('V', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$t47 = $l2 + 144; $t48 = 0; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l2 + 136; $t50 = 2; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
f195(($l2 + 96) & 0xFFFFFFFF, ($l2 + 84) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
f25(($l2 + 96) & 0xFFFFFFFF);
f108(($l2 + 124) & 0xFFFFFFFF, 1064733, 3);
$t51 = $l2 + 72; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = $l2 + 152; $t53 = unpack('V', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l2 + 144; $t55 = 0; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l2 + 136; $t57 = 2; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
f195(($l2 + 96) & 0xFFFFFFFF, ($l2 + 84) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
f25(($l2 + 96) & 0xFFFFFFFF);
f108(($l2 + 124) & 0xFFFFFFFF, 1064736, 4);
$t58 = $l2 + 76; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = $l2 + 152; $t60 = unpack('V', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$t61 = $l2 + 144; $t62 = 0; if ($t61 + 8 > $__hbN) __oob($t61);
__st64($__hbM, $t61, $t62);
$t63 = $l2 + 136; $t64 = 2; if ($t63 + 1 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255);
f195(($l2 + 96) & 0xFFFFFFFF, ($l2 + 84) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
f25(($l2 + 96) & 0xFFFFFFFF);
f108(($l2 + 124) & 0xFFFFFFFF, 1064740, 6);
$t65 = $l2 + 80; if ($t65 + 4 > $__hbN) __oob($t65);
$t66 = $l2 + 152; $t67 = unpack('V', $__hbM, $t65)[1]; if ($t66 + 8 > $__hbN) __oob($t66);
__st64($__hbM, $t66, $t67);
$t68 = $l2 + 144; $t69 = 0; if ($t68 + 8 > $__hbN) __oob($t68);
__st64($__hbM, $t68, $t69);
$t70 = $l2 + 136; $t71 = 2; if ($t70 + 1 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255);
f195(($l2 + 96) & 0xFFFFFFFF, ($l2 + 84) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
f25(($l2 + 96) & 0xFFFFFFFF);
$t72 = $l2 + 92; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = $l5 + 8; $t74 = unpack('V', $__hbM, $t72)[1]; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 84; if ($t75 + 8 > $__hbN) __oob($t75);
$t76 = $l5; $t77 = unpack('P', $__hbM, $t75)[1]; if ($t76 + 8 > $__hbN) __oob($t76);
__st64($__hbM, $t76, $t77);
f28(($l2 + 56) & 0xFFFFFFFF);
$t78 = $l4; $t79 = 5; if ($t78 + 1 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255);
$t80 = $l2 + 41; if ($t80 + 8 > $__hbN) __oob($t80);
$t81 = (($l4 + 1) & 0xFFFFFFFF); $t82 = unpack('P', $__hbM, $t80)[1]; if ($t81 + 8 > $__hbN) __oob($t81);
__st64($__hbM, $t81, $t82);
$t83 = $l2 + 48; if ($t83 + 8 > $__hbN) __oob($t83);
$t84 = (($l4 + 8) & 0xFFFFFFFF); $t85 = unpack('P', $__hbM, $t83)[1]; if ($t84 + 8 > $__hbN) __oob($t84);
__st64($__hbM, $t84, $t85);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t86 = $l0 + 8; if ($t86 + 4 > $__hbN) __oob($t86);
$l6 = unpack('V', $__hbM, $t86)[1];
$t87 = $l0; if ($t87 + 4 > $__hbN) __oob($t87);
$t88 = $l2 + 60; $t89 = unpack('V', $__hbM, $t87)[1]; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2 + 56; $t91 = $l6; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
f118(($l2 + 56) & 0xFFFFFFFF);
$t92 = $l1; if ($t92 + 4 > $__hbN) __oob($t92);
$t93 = (unpack('V', $__hbM, $t92)[1]); $t94 = $l3; if ($t93 + 4 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255); $__hbM[$t93 + 1] = chr(($t94 >> 8) & 255); $__hbM[$t93 + 2] = chr(($t94 >> 16) & 255); $__hbM[$t93 + 3] = chr(($t94 >> 24) & 255);
$__hbG0 = ($l2 + 160) & 0xFFFFFFFF;
return;
} while (false);
$t95 = $l2 + 140; if ($t95 + 4 > $__hbN) __oob($t95);
$t96 = $l2 + 96; $t97 = unpack('V', $__hbM, $t95)[1]; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
f2990(1064852, 43, ($l2 + 96) & 0xFFFFFFFF, 1064836, 1064712);
throw new \RuntimeException('wasm trap: unreachable');
}

function f15($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
f16($l0, $l1, 1064674, 1);
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 255);
if ($t1) { break 1; }
f17($l0, $l1, $l0, $l3, $l4);
$t2 = $l0; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) !== 255);
if ($t3) { break 1; }
f16($l0, $l1, 1064674, 1);
} while (false);
}

function f16($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
f199(unpack('V', $__hbM, $t0)[1], $l2, $l3);
$t1 = $l0; $t2 = 255; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
}

function f17($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
while (true) {
$l6 = 0;
do {
while (true) {
do {
$t0 = ($l4 !== $l6);
if ($t0) { break 1; }
do {
$t1 = ($l4 === 0);
if ($t1) { break 1; }
f16($l0, $l1, $l3, $l4);
break 4;
} while (false);
$t2 = $l0; $t3 = 255; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
break 3;
} while (false);
$l7 = ($l3 + $l6) & 0xFFFFFFFF;
$l8 = ($l6 + 1) & 0xFFFFFFFF;
$l6 = $l8;
$t4 = $l7; if ($t4 + 1 > $__hbN) __oob($t4);
$l9 = ord($__hbM[$t4]);
$t5 = $l9 + 1065108; if ($t5 + 1 > $__hbN) __oob($t5);
$l7 = ord($__hbM[$t5]);
$t6 = ($l7 === 0);
if ($t6) { continue 1; }
break;
}
do {
$t7 = ($l8 === 1);
if ($t7) { break 1; }
f16($l0, $l1, $l3, ($l8 + 4294967295) & 0xFFFFFFFF);
$t8 = $l0; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) !== 255);
if ($t9) { break 2; }
} while (false);
do {
do {
$t10 = ($l7 !== 117);
if ($t10) { break 1; }
$t11 = $l5 + 8; $t12 = 808482140; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l9 & 15) + 1065364; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = $l5 + 13; $t15 = ord($__hbM[$t13]); if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = ($l9 >> (4 & 31)) + 1065364; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = $l5 + 12; $t18 = ord($__hbM[$t16]); if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
f16($l0, $l1, ($l5 + 8) & 0xFFFFFFFF, 6);
break 2;
} while (false);
$t19 = $l5 + 15; $t20 = $l7; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l5 + 14; $t22 = 92; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
f16($l0, $l1, ($l5 + 14) & 0xFFFFFFFF, 2);
} while (false);
$l4 = ($l4 - $l8) & 0xFFFFFFFF;
$l3 = ($l3 + $l8) & 0xFFFFFFFF;
$t23 = $l0; if ($t23 + 1 > $__hbN) __oob($t23);
$t24 = ((ord($__hbM[$t23])) === 255);
if ($t24) { continue 2; }
} while (false);
break;
}
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f18($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = __mul32((unpack('V', $__hbM, $t3)[1]), 24);
$t4 = $l2 + 12; $t5 = ($l3 + $l1) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f182($l2, ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
f228(($l2 + 32) & 0xFFFFFFFF, unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
do {
do {
$t8 = $l2 + 32; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 4294967295);
if ($t9) { break 1; }
$t10 = $l2 + 36; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 4; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = 255; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
break 2;
} while (false);
$t15 = $l2 + 40; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l2 + 24; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 32; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
do {
while (true) {
$t21 = ($l1 === 0);
if ($t21) { break 2; }
$l1 = ($l1 + 4294967272) & 0xFFFFFFFF;
$t22 = $l2 + 32; $t23 = $l3; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t24 = f101(($l2 + 16) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$l4 = $t24;
$t25 = ($l4 === 0);
if ($t25) { continue 1; }
break;
}
$t26 = $l0 + 4; $t27 = $l4; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = 255; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$t30 = $l2 + 8; $t31 = $l3; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
f27(($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t32 = $l0; $t33 = 4; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = $l2 + 16; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l2 + 35; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l2 + 32; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l0 + 1; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l2 + 24; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l2 + 43; $t42 = unpack('V', $__hbM, $t40)[1]; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 39; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l0 + 8; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f19($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f20($l0, $l1);
return;
} while (false);
$t2 = $l0; $t3 = 0; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
}

function f20($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
f24($l0, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
}

function f21($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f22($l0, ($l2 + 12) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f22($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } else { break 1; }
} while (false);
$t3 = $l0; $t4 = 0; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
break 6;
} while (false);
$t5 = $l0; $t6 = 1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l1 + 1; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = $l0 + 1; $t9 = ord($__hbM[$t7]); if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
break 5;
} while (false);
f110($l0, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
$t10 = $l1 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l1 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
f24($l0, unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1]);
break 3;
} while (false);
f18($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t12 = $l1 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
f227(($l2 + 40) & 0xFFFFFFFF, 1, unpack('V', $__hbM, $t12)[1]);
do {
$t13 = $l2 + 40; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ((unpack('V', $__hbM, $t13)[1]) !== 4294967294);
if ($t14) { break 1; }
$t15 = $l2 + 44; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 4; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 255; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
break 2;
} while (false);
$t20 = $l2 + 56; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l2 + 32; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l2 + 48; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l2 + 24; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l2 + 40; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l2 + 16; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l1 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l3 = unpack('V', $__hbM, $t29)[1];
$t30 = $l1 + 12; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l1 + 4; if ($t31 + 4 > $__hbN) __oob($t31);
$l1 = unpack('V', $__hbM, $t31)[1];
$t32 = $l2 + 72; $t33 = ($l1) ? (unpack('V', $__hbM, $t30)[1]) : 0; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 68; $t35 = $l3; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 64; $t37 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 60; $t39 = 0; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$l4 = (int)(($l1 !== 0));
$t40 = $l2 + 56; $t41 = $l4; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 52; $t43 = $l3; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l2 + 48; $t45 = $l1; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 44; $t47 = 0; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 40; $t49 = $l4; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
do {
while (true) {
f155(($l2 + 8) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF);
$t50 = $l2 + 8; if ($t50 + 4 > $__hbN) __oob($t50);
$l1 = unpack('V', $__hbM, $t50)[1];
$t51 = ($l1 === 0);
if ($t51) { break 2; }
$t52 = $l2 + 12; if ($t52 + 4 > $__hbN) __oob($t52);
$t53 = f111(($l2 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__hbM, $t52)[1]);
$l1 = $t53;
$t54 = ($l1 === 0);
if ($t54) { continue 1; }
break;
}
$t55 = $l0; $t56 = 255; if ($t55 + 1 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255);
$t57 = $l0 + 4; $t58 = $l1; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
f183(($l2 + 28) & 0xFFFFFFFF);
f28(($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t59 = $l2 + 32; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l2 + 56; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = $l2 + 24; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l2 + 48; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
$t65 = $l2 + 16; if ($t65 + 8 > $__hbN) __oob($t65);
$t66 = $l2 + 40; $t67 = unpack('P', $__hbM, $t65)[1]; if ($t66 + 8 > $__hbN) __oob($t66);
__st64($__hbM, $t66, $t67);
f221($l0, ($l2 + 40) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f23($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
f24($l0, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
}

function f24($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
f108(($l3 + 20) & 0xFFFFFFFF, $l1, $l2);
$t0 = $l3 + 28; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 16; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3 + 20; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l3 + 8; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l0; $t7 = 3; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l3 + 5; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0 + 1; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l3 + 12; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f25($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
$t1 = $l1;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 2; } elseif ($t1 === 4) { break 3; } else { break 1; }
} while (false);
$t2 = ($l1 === 255);
if ($t2) { break 3; }
f183(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
f26(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
f27(($l0 + 4) & 0xFFFFFFFF);
} while (false);
}

function f26($l0) {
f1451($l0);
f1546($l0);
}

function f27($l0) {
f185($l0);
f186($l0);
}

function f28($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f26($l0);
} while (false);
}

function f29($l0) {
$l1 = 0;
throw new \RuntimeException('wasm trap: unreachable');
}

function f30($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f31($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 52; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
f32($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 56; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) === 255);
if ($t3) { break 1; }
f33($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 64; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l3 === 0);
if ($t5) { break 1; }
f34($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = __mul32((unpack('V', $__hbM, $t6)[1]), 24);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
while (true) {
do {
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
f35(($l3 + 8) & 0xFFFFFFFF);
$t9 = $l3 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l5 === 0);
if ($t10) { break 2; }
f34($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l1 + 84; if ($t11 + 4 > $__hbN) __oob($t11);
f2604($l2, ((unpack('V', $__hbM, $t11)[1]) + 8) & 0xFFFFFFFF);
$t12 = $l2 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = ((unpack('V', $__hbM, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$l3 = unpack('V', $__hbM, $t13)[1];
while (true) {
do {
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = $l3 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l4 = unpack('V', $__hbM, $t15)[1];
do {
do {
do {
do {
do {
$t16 = $l3; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = ord($__hbM[$t16]);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 4; } elseif ($t17 === 4) { break 5; } else { break 1; }
} while (false);
f36($l0, ($l4 + 8) & 0xFFFFFFFF);
break 6;
} while (false);
f31($l0, ($l4 + 8) & 0xFFFFFFFF);
f37($l0, ($l4 + 24) & 0xFFFFFFFF);
$t18 = $l4 + 32; if ($t18 + 4 > $__hbN) __oob($t18);
f38($l0, unpack('V', $__hbM, $t18)[1], $l3);
break 5;
} while (false);
f31($l0, ($l4 + 8) & 0xFFFFFFFF);
f37($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t19 = $l4 + 32; if ($t19 + 4 > $__hbN) __oob($t19);
$l1 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 1; }
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t21 = $l4 + 36; if ($t21 + 1 > $__hbN) __oob($t21);
$t22 = ((ord($__hbM[$t21])) === 255);
if ($t22) { break 4; }
f33($l0, ($l4 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
f31($l0, ($l4 + 8) & 0xFFFFFFFF);
f37($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t23 = $l4 + 32; if ($t23 + 4 > $__hbN) __oob($t23);
$l1 = unpack('V', $__hbM, $t23)[1];
$t24 = ($l1 === 0);
if ($t24) { break 1; }
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = $l4 + 36; if ($t25 + 1 > $__hbN) __oob($t25);
$t26 = ((ord($__hbM[$t25])) === 255);
if ($t26) { break 3; }
f33($l0, ($l4 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
f40($l0, $l4);
break 2;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f31($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = __mul32((unpack('V', $__hbM, $t0)[1]), 20);
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === 0);
if ($t2) { break 2; }
f33($l0, ($l3 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 4294967276) & 0xFFFFFFFF;
$l3 = ($l3 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f32($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = __mul32((unpack('V', $__hbM, $t0)[1]), 60);
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === 0);
if ($t2) { break 2; }
f43($l0, $l3);
$l1 = ($l1 + 4294967236) & 0xFFFFFFFF;
$l3 = ($l3 + 60) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

