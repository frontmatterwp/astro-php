<?php
namespace AstroValidation;
function f463($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]); if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f694(unpack('V', $__hbM, $t0)[1], ((((unpack('V', $__hbM, $t2)[1]) + (__mul32(((0 - $l1) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF) + 4294967260) & 0xFFFFFFFF);
return $t3;
}

function f464($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f1327($l1, ($l3 + 12) & 0xFFFFFFFF);
__copy($__hbM, $l0, ($l2 + 4294967260) & 0xFFFFFFFF, 36);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 36; $t4 = __divs32((((unpack('V', $__hbM, $t2)[1]) - $l2) & 0xFFFFFFFF), 36); if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f465($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l5 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f451(($l5 + 48) & 0xFFFFFFFF, $l7, 36, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5 + 52; if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l8; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l9; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l10; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738404; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$l4 = unpack('V', $__hbM, $t25)[1];
$t26 = $l4; if ($t26 + 8 > $__hbN) __oob($t26);
$l14 = ((unpack('P', $__hbM, $t26)[1]) ^ -1) & -9187201950435737472;
$l11 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l2 = (4294967260 - (__mul32($l3, 36))) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967008) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 + 8 > $__hbN) __oob($t29);
$l14 = ((unpack('P', $__hbM, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f466(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f453($l11, $l15);
$l7 = $t31;
$l13 = (($l15 & 0xFFFFFFFF)) >> (25 & 31);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$t36 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
__copy($__hbM, ($l10 + (__mul32(($l7 ^ 4294967295), 36))) & 0xFFFFFFFF, ((((unpack('V', $__hbM, $t36)[1]) + (__mul32($l12, 4294967260))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF, 36);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = $l1 + 12; if ($t37 + 4 > $__hbN) __oob($t37);
$l3 = unpack('V', $__hbM, $t37)[1];
$t38 = $l5 + 44; $t39 = $l3; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l5 + 40; $t41 = ($l8 - $l3) & 0xFFFFFFFF; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
f454($l1, $l11);
f455(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f456($l1, ($l5 + 16) & 0xFFFFFFFF, 1067544, 36);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t42 = $l5 + 4; if ($t42 + 4 > $__hbN) __oob($t42);
$l8 = unpack('V', $__hbM, $t42)[1];
$t43 = $l5; if ($t43 + 4 > $__hbN) __oob($t43);
$l9 = unpack('V', $__hbM, $t43)[1];
} while (false);
$t44 = $l0 + 4; $t45 = $l8; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0; $t47 = $l9; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
}

function f466($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f2621(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t2)[1]) + (__mul32(((0 - $l2) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF) + 4294967260) & 0xFFFFFFFF);
return $t3;
}

function f467($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__hbM, $t0)[1]));
if ($t1) { break 1; }
f465(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f468($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l5 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f451(($l5 + 48) & 0xFFFFFFFF, $l7, 12, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5 + 52; if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l8; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l9; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l10; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738380; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$l4 = unpack('V', $__hbM, $t25)[1];
$t26 = $l4; if ($t26 + 8 > $__hbN) __oob($t26);
$l14 = ((unpack('P', $__hbM, $t26)[1]) ^ -1) & -9187201950435737472;
$l11 = ((($l5 + 20) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l2 = (4294967284 - (__mul32($l3, 12))) & 0xFFFFFFFF;
do {
while (true) {
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967200) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 + 8 > $__hbN) __oob($t29);
$l14 = ((unpack('P', $__hbM, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f459(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f453($l11, $l15);
$l7 = $t31;
$l13 = (($l15 & 0xFFFFFFFF)) >> (25 & 31);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$l7 = ($l10 + (__mul32(($l7 ^ 4294967295), 12))) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$l2 = ((((unpack('V', $__hbM, $t36)[1]) + (__mul32($l12, 4294967284))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t37 = $l2 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l7 + 8; $t39 = unpack('V', $__hbM, $t37)[1]; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l7; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l1 + 12; if ($t43 + 4 > $__hbN) __oob($t43);
$l3 = unpack('V', $__hbM, $t43)[1];
$t44 = $l5 + 44; $t45 = $l3; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 40; $t47 = ($l8 - $l3) & 0xFFFFFFFF; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
f454($l1, $l11);
f455(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f456($l1, ($l5 + 16) & 0xFFFFFFFF, 1067588, 12);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t48 = $l5 + 4; if ($t48 + 4 > $__hbN) __oob($t48);
$l8 = unpack('V', $__hbM, $t48)[1];
$t49 = $l5; if ($t49 + 4 > $__hbN) __oob($t49);
$l9 = unpack('V', $__hbM, $t49)[1];
} while (false);
$t50 = $l0 + 4; $t51 = $l8; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l9; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
}

function f469($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__hbM, $t0)[1]));
if ($t1) { break 1; }
f468(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f470($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l2 = (($l7 < 8)) ? $l7 : (__mul32(($l8 >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f471(($l5 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, 24, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5 + 52; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l4 === 0);
if ($t11) { break 5; }
$t12 = $l5 + 68; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l5 + 40; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l5 + 60; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l5 + 32; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l5 + 28; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 24; $t21 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l5 + 20; $t23 = $l4; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$l3 = unpack('V', $__hbM, $t24)[1];
$t25 = $l3; if ($t25 + 8 > $__hbN) __oob($t25);
$l13 = unpack('P', $__hbM, $t25)[1];
$t26 = $l5 + 64; $t27 = $l3; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l5 + 60; $t29 = $l6; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l5 + 56; $t31 = 0; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5 + 48; $t33 = ($l13 ^ -1) & -9187201950435737472; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$l4 = ($l5 + 32) & 0xFFFFFFFF;
do {
while (true) {
$t34 = ($l6 === 0);
if ($t34) { break 2; }
do {
while (true) {
f472($l5, ($l5 + 48) & 0xFFFFFFFF);
$t35 = $l5; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = (unpack('V', $__hbM, $t35)[1]) & 1;
if ($t36) { break 2; }
$t37 = $l5 + 64; if ($t37 + 4 > $__hbN) __oob($t37);
$l3 = unpack('V', $__hbM, $t37)[1];
$t38 = $l5 + 64; $t39 = ($l3 + 8) & 0xFFFFFFFF; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l5 + 56; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l5 + 56; $t42 = ((unpack('V', $__hbM, $t40)[1]) + 8) & 0xFFFFFFFF; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 8; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l5 + 48; $t45 = ((unpack('P', $__hbM, $t43)[1]) ^ -1) & -9187201950435737472; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l5 + 4; if ($t46 + 4 > $__hbN) __oob($t46);
$l3 = unpack('V', $__hbM, $t46)[1];
$t47 = $l5 + 60; if ($t47 + 4 > $__hbN) __oob($t47);
$l6 = ((unpack('V', $__hbM, $t47)[1]) + 4294967295) & 0xFFFFFFFF;
$t48 = $l5 + 60; $t49 = $l6; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 56; if ($t50 + 4 > $__hbN) __oob($t50);
$l2 = ($l3 + (unpack('V', $__hbM, $t50)[1])) & 0xFFFFFFFF;
$t51 = f473(($l5 + 16) & 0xFFFFFFFF, $l1, $l2);
$t52 = f474($l4, $t51);
$l3 = $t52;
$t53 = $l5 + 32; if ($t53 + 4 > $__hbN) __oob($t53);
$l3 = ((unpack('V', $__hbM, $t53)[1]) + (__mul32(($l3 ^ 4294967295), 24))) & 0xFFFFFFFF;
$t54 = $l1; if ($t54 + 4 > $__hbN) __oob($t54);
$l2 = ((unpack('V', $__hbM, $t54)[1]) + (__mul32(($l2 ^ 4294967295), 24))) & 0xFFFFFFFF;
$t55 = $l2 + 16; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l3 + 16; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l2 + 8; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l3 + 8; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$t61 = $l2; if ($t61 + 8 > $__hbN) __oob($t61);
$t62 = $l3; $t63 = unpack('P', $__hbM, $t61)[1]; if ($t62 + 8 > $__hbN) __oob($t62);
__st64($__hbM, $t62, $t63);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t64 = $l1 + 12; if ($t64 + 4 > $__hbN) __oob($t64);
$l3 = unpack('V', $__hbM, $t64)[1];
$t65 = $l5 + 44; $t66 = $l3; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l5 + 40; if ($t67 + 4 > $__hbN) __oob($t67);
$t68 = $l5 + 40; $t69 = ((unpack('V', $__hbM, $t67)[1]) - $l3) & 0xFFFFFFFF; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
f454($l1, $l4);
f475(($l5 + 20) & 0xFFFFFFFF);
break 3;
} while (false);
f476($l1);
$l2 = 0;
while (true) {
do {
do {
$l3 = $l2;
$t70 = ($l3 === $l8);
if ($t70) { break 1; }
$l2 = ($l3 + 1) & 0xFFFFFFFF;
$t71 = $l1; if ($t71 + 4 > $__hbN) __oob($t71);
$l4 = unpack('V', $__hbM, $t71)[1];
$l9 = ($l4 + $l3) & 0xFFFFFFFF;
$t72 = $l9; if ($t72 + 1 > $__hbN) __oob($t72);
$t73 = ((ord($__hbM[$t72])) !== 128);
if ($t73) { continue 3; }
$l10 = ($l4 + (__mul32(($l3 ^ 4294967295), 24))) & 0xFFFFFFFF;
while (true) {
$t74 = f473(($l5 + 16) & 0xFFFFFFFF, $l1, $l3);
$l13 = $t74;
$l11 = $l7 & (($l13 & 0xFFFFFFFF));
$t75 = f477($l1, $l13);
$l12 = $t75;
$t76 = ((((($l3 - $l11) & 0xFFFFFFFF) ^ (($l12 - $l11) & 0xFFFFFFFF)) & $l7) < 8);
if ($t76) { break 3; }
$l11 = ($l4 + (__mul32(($l12 ^ 4294967295), 24))) & 0xFFFFFFFF;
do {
$t77 = f478($l1, $l12, $l13);
$t78 = (($t77 & 255) === 255);
if ($t78) { break 1; }
f2834($l10, $l11, 6);
continue 2;
} while (false);
break;
}
$t79 = $l9; $t80 = 255; if ($t79 + 1 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255);
$t81 = (((($l4 + ($l7 & (($l3 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t82 = 255; if ($t81 + 1 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255);
$t83 = $l10 + 16; if ($t83 + 8 > $__hbN) __oob($t83);
$t84 = $l11 + 16; $t85 = unpack('P', $__hbM, $t83)[1]; if ($t84 + 8 > $__hbN) __oob($t84);
__st64($__hbM, $t84, $t85);
$t86 = $l10 + 8; if ($t86 + 8 > $__hbN) __oob($t86);
$t87 = $l11 + 8; $t88 = unpack('P', $__hbM, $t86)[1]; if ($t87 + 8 > $__hbN) __oob($t87);
__st64($__hbM, $t87, $t88);
$t89 = $l10; if ($t89 + 8 > $__hbN) __oob($t89);
$t90 = $l11; $t91 = unpack('P', $__hbM, $t89)[1]; if ($t90 + 8 > $__hbN) __oob($t90);
__st64($__hbM, $t90, $t91);
continue 3;
} while (false);
$t92 = $l1 + 8; $t93 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - $l6) & 0xFFFFFFFF; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
break 4;
} while (false);
f479($l1, $l3, $l13);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f480($l4);
$l2 = 0;
break 2;
} while (false);
$l2 = 4294967295;
} while (false);
} while (false);
$t94 = $l0 + 4; $t95 = $l3; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0; $t97 = $l2; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$__hbG0 = ($l5 + 80) & 0xFFFFFFFF;
}

function f471($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l4 = 1067680;
$l3 = 0;
$l6 = 0;
$l7 = 0;
break 2;
} while (false);
do {
do {
do {
do {
do {
$t1 = ($l3 < 15);
if ($t1) { break 1; }
$t2 = ($l3 > 536870911);
if ($t2) { break 3; }
$l7 = (1 << (((32 - (__clz32((((__divu((($l3 << (3 & 31)) & 0xFFFFFFFF), 7)) + 4294967295) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = (($l3 < 4)) ? 4 : ((($l3 & 8) + 8) & 0xFFFFFFFF);
} while (false);
f489(($l5 + 36) & 0xFFFFFFFF, $l2, 8, $l7);
do {
$t3 = $l5 + 36; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
$t5 = $l5 + 44; if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
$t6 = $l5 + 40; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = unpack('V', $__hbM, $t6)[1];
f490(($l5 + 8) & 0xFFFFFFFF, $l1, $l3, $l6);
do {
$t7 = $l5 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = unpack('V', $__hbM, $t7)[1];
$t8 = $l9;
if ($t8) { break 1; }
$t9 = ($l4 === 0);
if ($t9) { break 5; }
f2941($l3, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t10 = $l5 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l3 === $l6);
if ($t11) { break 1; }
$t12 = f2871($l3, $l2, 8, 8);
$l7 = $t12;
f489(($l5 + 36) & 0xFFFFFFFF, $l2, 8, $l7);
$t13 = $l5 + 44; if ($t13 + 4 > $__hbN) __oob($t13);
$l8 = unpack('V', $__hbM, $t13)[1];
} while (false);
$t14 = $l5 + 32; $t15 = 0; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l5 + 20; $t17 = ($l9 + $l8) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l3 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t18 = $l5 + 24; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 28; $t21 = (($l3 < 8)) ? $l3 : (__mul32(($l7 >> (3 & 31)), 7)); if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
f2870($l5, ($l5 + 20) & 0xFFFFFFFF);
do {
$t22 = $l5 + 4; if ($t22 + 4 > $__hbN) __oob($t22);
$l3 = unpack('V', $__hbM, $t22)[1];
$t23 = ($l3 === 0);
if ($t23) { break 1; }
$t24 = $l5; if ($t24 + 4 > $__hbN) __oob($t24);
__fill($__hbM, unpack('V', $__hbM, $t24)[1], 255, $l3);
} while (false);
$t25 = $l5 + 28; if ($t25 + 4 > $__hbN) __oob($t25);
$l6 = unpack('V', $__hbM, $t25)[1];
$t26 = $l5 + 24; if ($t26 + 4 > $__hbN) __oob($t26);
$l3 = unpack('V', $__hbM, $t26)[1];
$t27 = $l5 + 20; if ($t27 + 4 > $__hbN) __oob($t27);
$l4 = unpack('V', $__hbM, $t27)[1];
$t28 = ($l4 === 0);
if ($t28) { break 4; }
$t29 = $l5 + 32; if ($t29 + 4 > $__hbN) __oob($t29);
$l7 = unpack('V', $__hbM, $t29)[1];
break 5;
} while (false);
f480($l4);
break 2;
} while (false);
f480($l4);
$l3 = 0;
} while (false);
} while (false);
$t30 = $l0 + 8; $t31 = $l6; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 4; $t33 = $l3; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 0; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = $l0 + 24; $t37 = $l7; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 20; $t39 = $l6; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 16; $t41 = $l3; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 12; $t43 = $l4; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 8; $t45 = 8; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 4; $t47 = $l2; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0; $t49 = $l1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
$__hbG0 = ($l5 + 48) & 0xFFFFFFFF;
}

function f472($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l1; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$t1 = (((int)(($l2 === 0))) === 0);
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1; $t3 = (__add64($l2, -1)) & $l2; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$l3 = (((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31);
$l1 = 1;
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f473($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f507(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t2)[1]) + (__mul32(((0 - $l2) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
return $t3;
}

function f474($l0, $l1) {
$l2 = 0;
$t0 = f477($l0, $l1);
$l2 = $t0;
f479($l0, $l2, $l1);
return $l2;
}

function f475($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
$t0 = $l0 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
f489(($l1 + 4) & 0xFFFFFFFF, unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], ($l2 + 1) & 0xFFFFFFFF);
$t5 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (unpack('V', $__hbM, $t5)[1]) + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l0 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l3 !== (((unpack('V', $__hbM, $t8)[1]) - (unpack('V', $__hbM, $t9)[1])) & 0xFFFFFFFF));
if ($t10) { break 1; }
$t11 = $l1 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l2 + 16; $t13 = ($l3 + (unpack('V', $__hbM, $t11)[1])) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f476($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = ((unpack('V', $__hbM, $t0)[1]) + 1) & 0xFFFFFFFF;
$l2 = (($l1 >> (3 & 31)) + ((int)((($l1 & 7) !== 0)))) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l0 = $l3;
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
$t3 = $l0; if ($t3 + 8 > $__hbN) __oob($t3);
$l4 = unpack('P', $__hbM, $t3)[1];
$t4 = $l0; $t5 = __add64(((__shru64(($l4 ^ -1), 7)) & 72340172838076673), ($l4 | 9187201950435737471)); if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t6 = ($l1 < 8);
if ($t6) { break 1; }
$t7 = $l3; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = (($l3 + $l1) & 0xFFFFFFFF); $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
return;
} while (false);
do {
$t10 = ($l1 === 0);
if ($t10) { break 1; }
__copy($__hbM, ($l3 + 8) & 0xFFFFFFFF, $l3, $l1);
} while (false);
}

function f477($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 20; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$l4 = $l3 & (($l1 & 0xFFFFFFFF));
$t3 = $l2 + 16; $t4 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$l6 = 8;
do {
while (true) {
$t6 = (($l5 + $l4) & 0xFFFFFFFF); if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l2 + 24; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
f731(($l2 + 8) & 0xFFFFFFFF, $l0, ($l2 + 24) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t9 = $l2 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = unpack('V', $__hbM, $t9)[1];
if ($t10) { break 2; }
$t11 = $l2 + 20; $t12 = $l6; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$l4 = (($l4 + $l6) & 0xFFFFFFFF) & $l3;
$t13 = $l2 + 16; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l2 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = f732($l0, unpack('V', $__hbM, $t15)[1]);
$l0 = $t16;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
}

function f478($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (((unpack('V', $__hbM, $t0)[1]) + $l1) & 0xFFFFFFFF); if ($t1 + 1 > $__hbN) __oob($t1);
$l3 = ord($__hbM[$t1]);
f479($l0, $l1, $l2);
return $l3;
}

function f479($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$l4 = (($l2 & 0xFFFFFFFF)) >> (25 & 31);
$t1 = (($l3 + $l1) & 0xFFFFFFFF); $t2 = $l4; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((($l3 + ((unpack('V', $__hbM, $t3)[1]) & (($l1 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t5 = $l4; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
}

function f480($l0) {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
f2957(1068660, 57, 1068688);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f481($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l5 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l2 = (($l7 < 8)) ? $l7 : (__mul32(($l8 >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f471(($l5 + 48) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, 16, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = $l5 + 52; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = $l5 + 48; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l4 === 0);
if ($t11) { break 5; }
$t12 = $l5 + 68; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l5 + 40; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l5 + 60; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l5 + 32; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l5 + 28; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l5 + 24; $t21 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l5 + 20; $t23 = $l4; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; if ($t24 + 4 > $__hbN) __oob($t24);
$l3 = unpack('V', $__hbM, $t24)[1];
$t25 = $l3; if ($t25 + 8 > $__hbN) __oob($t25);
$l13 = unpack('P', $__hbM, $t25)[1];
$t26 = $l5 + 64; $t27 = $l3; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l5 + 60; $t29 = $l6; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l5 + 56; $t31 = 0; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5 + 48; $t33 = ($l13 ^ -1) & -9187201950435737472; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$l4 = ($l5 + 32) & 0xFFFFFFFF;
do {
while (true) {
$t34 = ($l6 === 0);
if ($t34) { break 2; }
do {
while (true) {
f472($l5, ($l5 + 48) & 0xFFFFFFFF);
$t35 = $l5; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = (unpack('V', $__hbM, $t35)[1]) & 1;
if ($t36) { break 2; }
$t37 = $l5 + 64; if ($t37 + 4 > $__hbN) __oob($t37);
$l3 = unpack('V', $__hbM, $t37)[1];
$t38 = $l5 + 64; $t39 = ($l3 + 8) & 0xFFFFFFFF; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l5 + 56; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l5 + 56; $t42 = ((unpack('V', $__hbM, $t40)[1]) + 8) & 0xFFFFFFFF; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 8; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l5 + 48; $t45 = ((unpack('P', $__hbM, $t43)[1]) ^ -1) & -9187201950435737472; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l5 + 4; if ($t46 + 4 > $__hbN) __oob($t46);
$l3 = unpack('V', $__hbM, $t46)[1];
$t47 = $l5 + 60; if ($t47 + 4 > $__hbN) __oob($t47);
$l6 = ((unpack('V', $__hbM, $t47)[1]) + 4294967295) & 0xFFFFFFFF;
$t48 = $l5 + 60; $t49 = $l6; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 56; if ($t50 + 4 > $__hbN) __oob($t50);
$l3 = ($l3 + (unpack('V', $__hbM, $t50)[1])) & 0xFFFFFFFF;
$t51 = f482(($l5 + 16) & 0xFFFFFFFF, $l1, $l3);
$t52 = f474($l4, $t51);
$l2 = $t52;
$t53 = $l5 + 32; if ($t53 + 4 > $__hbN) __oob($t53);
$l2 = ((unpack('V', $__hbM, $t53)[1]) + ((($l2 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t54 = $l1; if ($t54 + 4 > $__hbN) __oob($t54);
$l3 = ((unpack('V', $__hbM, $t54)[1]) + ((($l3 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t55 = $l3 + 8; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l2 + 8; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l3; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l2; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t61 = $l1 + 12; if ($t61 + 4 > $__hbN) __oob($t61);
$l3 = unpack('V', $__hbM, $t61)[1];
$t62 = $l5 + 44; $t63 = $l3; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l5 + 40; if ($t64 + 4 > $__hbN) __oob($t64);
$t65 = $l5 + 40; $t66 = ((unpack('V', $__hbM, $t64)[1]) - $l3) & 0xFFFFFFFF; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
f454($l1, $l4);
f475(($l5 + 20) & 0xFFFFFFFF);
break 3;
} while (false);
f476($l1);
$l2 = 0;
while (true) {
do {
do {
$l3 = $l2;
$t67 = ($l3 === $l8);
if ($t67) { break 1; }
$l2 = ($l3 + 1) & 0xFFFFFFFF;
$t68 = $l1; if ($t68 + 4 > $__hbN) __oob($t68);
$l4 = unpack('V', $__hbM, $t68)[1];
$l9 = ($l4 + $l3) & 0xFFFFFFFF;
$t69 = $l9; if ($t69 + 1 > $__hbN) __oob($t69);
$t70 = ((ord($__hbM[$t69])) !== 128);
if ($t70) { continue 3; }
$l10 = ($l4 + ((($l3 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
$t71 = f482(($l5 + 16) & 0xFFFFFFFF, $l1, $l3);
$l13 = $t71;
$l11 = $l7 & (($l13 & 0xFFFFFFFF));
$t72 = f477($l1, $l13);
$l12 = $t72;
$t73 = ((((($l3 - $l11) & 0xFFFFFFFF) ^ (($l12 - $l11) & 0xFFFFFFFF)) & $l7) < 8);
if ($t73) { break 3; }
$l11 = ($l4 + ((($l12 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$t74 = f478($l1, $l12, $l13);
$t75 = (($t74 & 255) === 255);
if ($t75) { break 1; }
f2834($l10, $l11, 4);
continue 2;
} while (false);
break;
}
$t76 = $l9; $t77 = 255; if ($t76 + 1 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255);
$t78 = (((($l4 + ($l7 & (($l3 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t79 = 255; if ($t78 + 1 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255);
$t80 = $l10 + 8; if ($t80 + 8 > $__hbN) __oob($t80);
$t81 = $l11 + 8; $t82 = unpack('P', $__hbM, $t80)[1]; if ($t81 + 8 > $__hbN) __oob($t81);
__st64($__hbM, $t81, $t82);
$t83 = $l10; if ($t83 + 8 > $__hbN) __oob($t83);
$t84 = $l11; $t85 = unpack('P', $__hbM, $t83)[1]; if ($t84 + 8 > $__hbN) __oob($t84);
__st64($__hbM, $t84, $t85);
continue 3;
} while (false);
$t86 = $l1 + 8; $t87 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - $l6) & 0xFFFFFFFF; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
break 4;
} while (false);
f479($l1, $l3, $l13);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f480($l4);
$l2 = 0;
break 2;
} while (false);
$l2 = 4294967295;
} while (false);
} while (false);
$t88 = $l0 + 4; $t89 = $l3; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0; $t91 = $l2; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$__hbG0 = ($l5 + 80) & 0xFFFFFFFF;
}

function f482($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f507(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t2)[1]) - (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF);
return $t3;
}

function f483($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
$t0 = $l1 + 16; if ($t0 + 2 > $__hbN) __oob($t0);
$t1 = (((($l2 ^ 4294967295) & ((ord($__hbM[$t0]) | (ord($__hbM[$t0 + 1]) << 8)))) & 61439) === 0);
if ($t1) { break 1; }
f484($l0, $l1, $l2, $l3);
} while (false);
}

function f484($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = ($l5) ? $l1 : 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = 1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
$t9 = f644(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 2; }
$t11 = $l1 + 8; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = f645(ord($__hbM[$t11]));
$l0 = $t12 & 65535;
$t13 = (($l0 & $l2) === $l0);
if ($t13) { continue 1; }
$t14 = f657($l1, $l3, $l2);
f306($l5, $t14);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f485($l0, $l1, $l2) {
global $__hbM, $__hbN;
do {
$t0 = $l1 + 16; if ($t0 + 2 > $__hbN) __oob($t0);
$t1 = (((($l2 ^ 4294967295) & ((ord($__hbM[$t0]) | (ord($__hbM[$t0 + 1]) << 8)))) & 61439) === 0);
if ($t1) { break 1; }
f486($l0, $l1, $l2, 1);
} while (false);
}

function f486($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = ($l5) ? $l1 : 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = 1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
$t9 = f644(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 2; }
$t11 = $l1 + 8; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = f645(ord($__hbM[$t11]));
$l0 = $t12 & 65535;
$t13 = (($l0 & $l2) === $l0);
if ($t13) { continue 1; }
$t14 = f665($l1, $l3, $l2);
f306($l5, $t14);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f487($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l5 === 0);
if ($t1) { break 1; }
f488(($l4 + 4) & 0xFFFFFFFF, $l2, $l3, ($l5 + 1) & 0xFFFFFFFF);
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l4 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l4 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l4 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
f174(((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF, unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1]);
} while (false);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f488($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
$l4 = __mul64($l1, $l3);
$t0 = ((__shru64($l4, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l1 = ($l4 & 0xFFFFFFFF);
$l5 = ((($l2 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t1 = ($l5 < $l1);
if ($t1) { break 1; }
$l1 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = $l5 & ((0 - $l2) & 0xFFFFFFFF);
$l3 = ($l1 + $l5) & 0xFFFFFFFF;
$t2 = ($l3 < $l1);
if ($t2) { break 2; }
do {
$t3 = ($l3 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t3) { break 1; }
$t4 = $l0 + 8; $t5 = $l5; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l2; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
return;
} while (false);
$t10 = $l0; $t11 = 0; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
return;
} while (false);
$t12 = $l0; $t13 = 0; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
return;
} while (false);
$t14 = $l0; $t15 = 0; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
}

function f489($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
$l4 = __mul64($l1, $l3);
$t0 = ((((__shru64($l4, 32)) & 0xFFFFFFFF)) === 0);
if ($t0) { break 1; }
$t1 = $l0; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
return;
} while (false);
do {
$l1 = ($l4 & 0xFFFFFFFF);
$l5 = ((($l2 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t3 = ($l5 >= $l1);
if ($t3) { break 1; }
$t4 = $l0; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
return;
} while (false);
do {
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l5 = $l5 & ((0 - $l2) & 0xFFFFFFFF);
$l1 = ($l3 + $l5) & 0xFFFFFFFF;
$t6 = ($l1 >= $l3);
if ($t6) { break 1; }
$t7 = $l0; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
do {
$t9 = ($l1 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t9) { break 1; }
$t10 = $l0 + 8; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
return;
} while (false);
$t16 = $l0; $t17 = 0; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
}

function f490($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = $l5 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l3 > $l1);
if ($t3) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t4 = $l5; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l1 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l5 + 16; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l4, $l2, $l3);
$l1 = $t8;
} while (false);
$t9 = $l0 + 4; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
}

function f491($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
while (true) {
$t4 = ($l1 === $l2);
if ($t4) { break 2; }
$l5 = ($l1 + 24) & 0xFFFFFFFF;
$t5 = $l4 + 8; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = (($l1 + 8) & 0xFFFFFFFF); if ($t7 + 1 > $__hbN) __oob($t7);
$l6 = ord($__hbM[$t7]);
$t8 = ($l6 === 255);
if ($t8) { break 2; }
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$l7 = unpack('P', $__hbM, $t9)[1];
$t10 = (($l1 + 16) & 0xFFFFFFFF); if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l4 + 23; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = (($l1 + 9) & 0xFFFFFFFF); if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
do {
$t16 = $l0 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l1 !== (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
f492($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t19 = $l0 + 4; $t20 = ($l1 + 1) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; if ($t21 + 4 > $__hbN) __oob($t21);
$l1 = ((unpack('V', $__hbM, $t21)[1]) + (__mul32($l1, 24))) & 0xFFFFFFFF;
$t22 = $l1 + 8; $t23 = $l6; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = $l1; $t25 = $l7; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l4 + 16; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l1 + 9; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l4 + 23; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l1 + 16; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$l1 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f493(($l4 + 8) & 0xFFFFFFFF);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f492($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = ((__divs32((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 24)) + 1) & 0xFFFFFFFF;
f669($l0, ($l1) ? $l1 : 4294967295);
}

function f493($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === $l2);
if ($t2) { break 2; }
$l3 = ($l1 + 24) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$l1 = $l3;
$t5 = $l4; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 255);
if ($t6) { continue 1; }
break;
}
} while (false);
}

function f494($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
while (true) {
$t4 = ($l1 === $l2);
if ($t4) { break 2; }
$l5 = ($l1 + 20) & 0xFFFFFFFF;
$t5 = $l4 + 8; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = (($l1 + 8) & 0xFFFFFFFF); if ($t7 + 1 > $__hbN) __oob($t7);
$l6 = ord($__hbM[$t7]);
$t8 = ($l6 === 255);
if ($t8) { break 2; }
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$l7 = unpack('P', $__hbM, $t9)[1];
$t10 = (($l1 + 16) & 0xFFFFFFFF); if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l4 + 23; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = (($l1 + 9) & 0xFFFFFFFF); if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
do {
$t16 = $l0 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l1 !== (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
f495($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t19 = $l0 + 4; $t20 = ($l1 + 1) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; if ($t21 + 4 > $__hbN) __oob($t21);
$l1 = ((unpack('V', $__hbM, $t21)[1]) + (__mul32($l1, 20))) & 0xFFFFFFFF;
$t22 = $l1 + 8; $t23 = $l6; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = $l1; $t25 = $l7; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l4 + 16; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l1 + 9; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l4 + 23; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l1 + 16; $t31 = unpack('V', $__hbM, $t29)[1]; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$l1 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f496(($l4 + 8) & 0xFFFFFFFF);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f495($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = ((__divs32((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 20)) + 1) & 0xFFFFFFFF;
f670($l0, ($l1) ? $l1 : 4294967295);
}

function f496($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === $l2);
if ($t2) { break 2; }
$l3 = ($l1 + 20) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$l1 = $l3;
$t5 = $l4; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 255);
if ($t6) { continue 1; }
break;
}
} while (false);
}

