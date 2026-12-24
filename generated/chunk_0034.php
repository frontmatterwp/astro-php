<?php
namespace AstroPHP\Internal\Generated;
function f1025($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f337($l1);
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 553; $t2 = ($l4 & 241) | 4; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$t3 = f1029($l1);
$l5 = $t3;
$t4 = $l1 + 553; $t5 = $l4; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = $l1 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l3 + 8; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l5 + 8; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l3; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l5 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l1 < 32);
if ($t16) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t17 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l1 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
$t19 = $l5 + 16; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = f2853($l4, 4, 32);
$l1 = $t21;
$t22 = $l1;
if ($t22) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = $l1 + 4; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; $t26 = $l2; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 8; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l3 + 8; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 16; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l1 + 24; $t34 = 4294967295; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l0 + 4; $t36 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = 0; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1026($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$t0 = $l2 + 16; if ($t0 < 0 || $t0 + 2 > $__astroPHP_N) __oob($t0);
$l4 = (ord($__astroPHP_M[$t0]) | (ord($__astroPHP_M[$t0 + 1]) << 8));
$t1 = (($l4 & 3584) === 0);
if ($t1) { break 1; }
f643($l1, $l2, 57855, $l1);
} while (false);
do {
do {
do {
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 166);
if ($t3) { break 1; }
f906(($l3 + 8) & 0xFFFFFFFF, $l1);
$t4 = (($l4 & 14) === 0);
if ($t4) { break 3; }
$t5 = $l1 + 552; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (ord($__astroPHP_M[$t5])) & 1;
if ($t6) { break 2; }
break 3;
} while (false);
f1027($l0, $l1);
break 3;
} while (false);
f666($l1, $l2, 61425, 0);
} while (false);
do {
$t7 = f303(($l3 + 16) & 0xFFFFFFFF, 1064780);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = f1028(unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t11);
} while (false);
$t12 = f423($l1, ($l3 + 8) & 0xFFFFFFFF);
$l1 = $t12;
$t13 = $l0 + 8; $t14 = 0; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l0 + 4; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = 65; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1027($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = ($l3 !== 160);
if ($t1) { break 1; }
f894(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 0;
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
do {
$t4 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t4) { break 1; }
do {
do {
$t5 = ($l3 === 108);
if ($t5) { break 1; }
$t6 = ($l3 === 166);
if ($t6) { break 2; }
f864(($l2 + 56) & 0xFFFFFFFF, $l1);
$t7 = f423($l1, ($l2 + 56) & 0xFFFFFFFF);
$l1 = $t7;
$l3 = 0;
$l4 = 64;
break 4;
} while (false);
f1093(($l2 + 24) & 0xFFFFFFFF, $l1);
$l3 = 1;
$t8 = $l2 + 24; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l4 = ord($__astroPHP_M[$t8]);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
break 3;
} while (false);
f906(($l2 + 32) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 40; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l2 + 44; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l2 + 32; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 36; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = f1094(unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1], unpack('V', $__astroPHP_M, $t12)[1], unpack('V', $__astroPHP_M, $t13)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t14);
$l3 = 0;
$l4 = 65;
$t15 = f423($l1, ($l2 + 32) & 0xFFFFFFFF);
$l1 = $t15;
break 2;
} while (false);
f894(($l2 + 16) & 0xFFFFFFFF, $l1);
$l3 = 0;
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l4 = ord($__astroPHP_M[$t16]);
$t17 = $l2 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
} while (false);
$t18 = $l0 + 8; $t19 = $l3; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l0 + 4; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0; $t23 = $l4; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1028($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073676, 50);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1029($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
f282($l1, $l0, 109, 132);
$t1 = $l0 + 548; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l0 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l0 < 32);
if ($t5) { break 1; }
$l0 = (($l0 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l0 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l4 + 16; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l3, 4, 32);
$l0 = $t10;
$t11 = $l0;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 4; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 16; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l0 + 24; $t23 = 4294967295; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1030($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f1017($l9, 2);
$t1 = f1031($l1, $t0, $l4, 1);
$l4 = $t1;
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 548; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = unpack('V', $__astroPHP_M, $t2)[1];
$t5 = unpack('V', $__astroPHP_M, $t3)[1];
$t6 = f1017($l9, 10);
$t7 = f1017($l9, 12);
$t8 = f1032($l9);
$t9 = f409($t4, $l2, $t5, $l3, $l10, $l5, $l6, $l4, 1, $l7, $t6, $t7, $l8, $t8);
$l9 = $t9;
f1033($l1, $l9);
$t10 = $l0 + 4; $t11 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = 1; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1031($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 8; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 44; $t4 = 0; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l4 + 28; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = f1233($l0, $l5, $l4, $l1, $l2, $l3, 1, ($l4 + 28) & 0xFFFFFFFF);
$l0 = $t7;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1032($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 2 > $__astroPHP_N) __oob($t0);
$l0 = (ord($__astroPHP_M[$t0]) | (ord($__astroPHP_M[$t0 + 1]) << 8));
$t1 = (($l0 & 8) === 0);
if ($t1) { break 1; }
$s0 = 2;
return $s0;
} while (false);
do {
$t2 = (($l0 & 4) === 0);
if ($t2) { break 1; }
$s0 = 1;
return $s0;
} while (false);
return ((($l0 >> (1 & 31)) & 1) + 4294967295) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1033($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1011($l0, $l1);
do {
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = f2553(ord($__astroPHP_M[$t0]));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (unpack('V', $__astroPHP_M, $t3)[1]) + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 0);
if ($t5) { break 1; }
$l3 = ($l1 + 24) & 0xFFFFFFFF;
f1470(($l2 + 16) & 0xFFFFFFFF, $l3);
do {
do {
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 1; }
$t8 = $l2 + 28; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 24; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 20; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
break 2;
} while (false);
$t11 = $l0 + 308; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 304; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
f2577(($l2 + 8) & 0xFFFFFFFF, $l3);
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
f757($l2, $l5, $l1, $l4, $l3, 1064820);
$t15 = $l2 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
} while (false);
$t17 = f1041($l1, $l5, $l4, $l3);
f306(($l0 + 320) & 0xFFFFFFFF, $t17);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1034($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1011($l0, $l1);
do {
do {
do {
$t0 = $l1 + 41; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 3; }
} while (false);
$t2 = $l1 + 32; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f992($l0, unpack('V', $__astroPHP_M, $t2)[1]);
break 2;
} while (false);
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f994($l0, unpack('V', $__astroPHP_M, $t3)[1]);
} while (false);
do {
$t4 = $l1 + 40; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = f2553(ord($__astroPHP_M[$t4]));
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 32; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (unpack('V', $__astroPHP_M, $t7)[1]) + 52; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 0);
if ($t9) { break 1; }
$l3 = ($l1 + 24) & 0xFFFFFFFF;
f1470(($l2 + 16) & 0xFFFFFFFF, $l3);
do {
do {
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l1 === 0);
if ($t11) { break 1; }
$t12 = $l2 + 28; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l2 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
break 2;
} while (false);
$t15 = $l0 + 308; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l0 + 304; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
f2577(($l2 + 8) & 0xFFFFFFFF, $l3);
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
f757($l2, $l5, $l1, $l4, $l3, 1064836);
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
} while (false);
$t21 = f1042($l1, $l5, $l4, $l3);
f306(($l0 + 320) & 0xFFFFFFFF, $t21);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1035($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l10 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l10;
$t0 = $l10 + 60; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l10 + 56; $t3 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l11 = 0;
do {
$t4 = $l1 + 552; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = f963($l1);
$l11 = $t6;
} while (false);
$l12 = 255;
do {
$t7 = f334($l1, 103);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l1 + 553; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l13 = ord($__astroPHP_M[$t9]);
$t10 = $l1 + 553; $t11 = ($l13 & 248) | 1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
f830(($l10 + 48) & 0xFFFFFFFF, $l1);
$t12 = $l10 + 52; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l14 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l10 + 48; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l12 = ord($__astroPHP_M[$t13]);
$t14 = $l1 + 553; $t15 = $l13; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
} while (false);
$t16 = $l10 + 68; $t17 = $l14; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l10 + 64; $t19 = $l12; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
do {
do {
do {
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l13 = ((unpack('P', $__astroPHP_M, $t20)[1]) & 0xFFFFFFFF);
$t21 = (($l13 & 255) === 134);
if ($t21) { break 1; }
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l22 = unpack('P', $__astroPHP_M, $t22)[1];
$t23 = f791($l1);
$t24 = $t23;
if ($t24) { break 2; }
f295(($l10 + 40) & 0xFFFFFFFF, $l13);
$t25 = $l10 + 40; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l10 + 44; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = f793(1065876, 1, unpack('V', $__astroPHP_M, $t25)[1], unpack('V', $__astroPHP_M, $t26)[1], ($l22 & 0xFFFFFFFF), ((__shru64($l22, 32)) & 0xFFFFFFFF));
f274(($l10 + 32) & 0xFFFFFFFF, $l1, $t27);
$t28 = $l10 + 36; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l10 + 32; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l8 = ord($__astroPHP_M[$t29]);
break 3;
} while (false);
f337($l1);
} while (false);
$t30 = f1017($l8, 0);
$l13 = $t30;
$t31 = f1017($l8, 10);
$l15 = $t31;
do {
$t32 = $l5;
if ($t32) { break 1; }
f1470(($l10 + 80) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
$t33 = $l10 + 80; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l16 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l16 === 0);
if ($t34) { break 1; }
$t35 = $l10 + 84; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l10 + 76; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l10 + 72; $t39 = $l16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l10 + 92; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l16 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l10 + 88; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l17 = unpack('V', $__astroPHP_M, $t41)[1];
do {
$t42 = f693(($l10 + 72) & 0xFFFFFFFF, 1064780);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$t44 = f1036($l17, $l16);
f306(($l1 + 320) & 0xFFFFFFFF, $t44);
} while (false);
$t45 = ($l15 === 0);
if ($t45) { break 1; }
$t46 = f693(($l10 + 72) & 0xFFFFFFFF, 1065868);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = $l1 + 553; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = (ord($__astroPHP_M[$t48])) & 64;
if ($t49) { break 1; }
$t50 = f1015($l17, $l16);
f306(($l1 + 320) & 0xFFFFFFFF, $t50);
} while (false);
do {
$t51 = (($l13 & ((int)((($l12 & 255) !== 255)))) === 0);
if ($t51) { break 1; }
f1470(($l10 + 80) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
do {
do {
$t52 = $l10 + 80; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l16 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l16 === 0);
if ($t53) { break 1; }
$t54 = $l10 + 92; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l17 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l10 + 88; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l18 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l10 + 84; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l19 = unpack('V', $__astroPHP_M, $t56)[1];
break 2;
} while (false);
$t57 = $l1 + 308; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l16 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l1 + 304; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l19 = unpack('V', $__astroPHP_M, $t58)[1];
f2577(($l10 + 24) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
$t59 = $l10 + 24; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l18 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l10 + 28; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l17 = unpack('V', $__astroPHP_M, $t60)[1];
f757(($l10 + 16) & 0xFFFFFFFF, $l19, $l16, $l18, $l17, 1064804);
$t61 = $l10 + 20; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l19 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l10 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l16 = unpack('V', $__astroPHP_M, $t62)[1];
} while (false);
$t63 = f1037($l16, $l19, $l18, $l17);
f306(($l1 + 320) & 0xFFFFFFFF, $t63);
} while (false);
do {
$t64 = $l1 + 553; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$t65 = (((ord($__astroPHP_M[$t64])) & 64) === 0);
if ($t65) { break 1; }
$t66 = (($l12 & 255) === 255);
if ($t66) { break 1; }
$t67 = f1017($l8, 9);
$l16 = $t67;
do {
$t68 = $l11;
if ($t68) { break 1; }
$t69 = $l16;
if ($t69) { break 2; }
} while (false);
f2577(($l10 + 8) & 0xFFFFFFFF, ($l10 + 64) & 0xFFFFFFFF);
$t70 = $l10 + 8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l10 + 12; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = f964(unpack('V', $__astroPHP_M, $t70)[1], unpack('V', $__astroPHP_M, $t71)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t72);
} while (false);
$t73 = $l1 + 548; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l16 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = f1017($l8, 4);
$l17 = $t74;
$t75 = f1017($l8, 12);
$l18 = $t75;
$t76 = $l6; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l6 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = f1017($l8, 9);
$l19 = $t77;
$t78 = f1032($l8);
$l20 = $t78;
do {
do {
do {
$t79 = $l1 + 544; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l21 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l21 + 8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l8 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l8 + 16; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l1 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = ($l1 < 60);
if ($t82) { break 1; }
$l1 = (($l1 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t83 = $l8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = ($l1 < (unpack('V', $__astroPHP_M, $t83)[1]));
if ($t84) { break 1; }
$t85 = $l8 + 16; $t86 = $l1; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
break 2;
} while (false);
$t87 = f2853($l21, 4, 60);
$l1 = $t87;
$t88 = ($l1 === 0);
if ($t88) { break 2; }
} while (false);
$t89 = $l1 + 4; $t90 = $l16; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1; $t92 = $l2; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 56; $t94 = $l20; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$t95 = $l1 + 55; $t96 = $l19; if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255);
$t97 = $l1 + 54; $t98 = $l7; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255);
$t99 = $l1 + 53; $t100 = $l6; if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255);
$t101 = $l1 + 52; $t102 = $l18; if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255);
$t103 = $l1 + 51; $t104 = $l17; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255);
$t105 = $l1 + 50; $t106 = $l15; if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255);
$t107 = $l1 + 49; $t108 = $l5; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255);
$t109 = $l1 + 48; $t110 = $l13; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255);
$t111 = $l1 + 44; $t112 = 4294967295; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l1 + 40; $t114 = $l14; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 36; $t116 = $l12; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255);
$t117 = $l1 + 32; $t118 = $l11; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1 + 28; $t120 = $l4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 24; $t122 = $l3; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255);
$t123 = $l9; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l1 + 8; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l9 + 8; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l1 + 16; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
$l8 = 2;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = $l0; $t130 = $l8; if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255);
$t131 = $l0 + 4; $t132 = $l1; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$__astroPHP_G0 = ($l10 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1036($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070050, 46);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1037($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1059528, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f510(1078431, ($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1038($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l9 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l9;
$l10 = 0;
do {
$t0 = $l1 + 552; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = f963($l1);
$l10 = $t2;
} while (false);
do {
do {
$t3 = f334($l1, 103);
$t4 = $t3;
if ($t4) { break 1; }
$l11 = 255;
break 2;
} while (false);
f316(($l9 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l9 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l12 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l9 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l11 = ord($__astroPHP_M[$t6]);
} while (false);
f807($l1);
$t7 = f1017($l7, 0);
$l13 = $t7;
do {
$t8 = $l7 + 16; if ($t8 < 0 || $t8 + 2 > $__astroPHP_N) __oob($t8);
$t9 = ((((ord($__astroPHP_M[$t8]) | (ord($__astroPHP_M[$t8 + 1]) << 8))) & 44833) === 0);
if ($t9) { break 1; }
f651($l1, $l7, 16606, 1);
} while (false);
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l14 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = f1017($l7, 10);
$l15 = $t11;
$t12 = f1017($l7, 12);
$l16 = $t12;
$t13 = f1032($l7);
$l17 = $t13;
do {
do {
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l18 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l18 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l7 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l1 < 56);
if ($t17) { break 1; }
$l1 = (($l1 + 4294967240) & 0xFFFFFFFF) & 4294967292;
$t18 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ($l1 < (unpack('V', $__astroPHP_M, $t18)[1]));
if ($t19) { break 1; }
$t20 = $l7 + 16; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = f2853($l18, 4, 56);
$l1 = $t22;
$t23 = $l1;
if ($t23) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l1 + 4; $t25 = $l14; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 53; $t29 = $l17; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = $l1 + 52; $t31 = $l6; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l1 + 51; $t33 = $l16; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l1 + 50; $t35 = $l15; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l1 + 49; $t37 = $l5; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$t38 = $l1 + 48; $t39 = $l13; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l1 + 44; $t41 = 4294967295; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l1 + 40; $t43 = $l12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 36; $t45 = $l11; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l1 + 32; $t47 = $l10; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l1 + 28; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 24; $t51 = $l3; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l8; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l1 + 8; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l8 + 8; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l1 + 16; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l0 + 4; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0; $t61 = 3; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$__astroPHP_G0 = ($l9 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1039($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1070718, 4, 1070722, 62);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1040($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
f1011($l0, $l1);
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 40; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f1043(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t5);
$t6 = $l1 + 32; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
} while (false);
do {
$t7 = $l2 + 36; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l3 === 0);
if ($t8) { break 1; }
$t9 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = f1044(unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t11);
$t12 = $l1 + 32; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
} while (false);
do {
$t13 = $l2 + 52; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) === 0);
if ($t14) { break 1; }
$t15 = $l2 + 48; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$t17 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = f1045(unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t19);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1041($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1059677, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f510(1078435, ($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1042($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1059601, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f510(1078886, ($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1043($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1075512, 4, 1075516, 45);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1044($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1075561, 4, 1075565, 58);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1075623, 48);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1045($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1073344, 4, 1073348, 59);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1046($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1074334, 48);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1074382, 32);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1047($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1074264, 4, 1074268, 51);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1074319, 15);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1048($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070968, 48);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

