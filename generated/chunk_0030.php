<?php
namespace AstroPHP\Internal\Generated;
function f914($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 20; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l5 = 0;
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f1335(($l4 + 36) & 0xFFFFFFFF, $l1, $l6 & 1, $l2, $l3);
$t2 = $l4 + 44; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === 255);
if ($t3) { break 2; }
$t4 = $l4 + 36; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l4 + 8; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l4 + 44; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l4 + 16; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
f1332($l1, $l5, ($l4 + 8) & 0xFFFFFFFF);
$l8 = (int)((($l7 & 255) === 10));
$t10 = f645($l7);
$l7 = $t10;
do {
$t11 = $l4 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = unpack('V', $__astroPHP_M, $t11)[1];
if ($t12) { break 1; }
$t13 = $l4 + 28; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 20; $t16 = 4; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l1 + 544; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l4 + 32; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
$l6 = $l6 | $l8;
$l5 = $l7 | $l5;
f711(($l4 + 20) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l4 + 28; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l4 + 20; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l0 + 16; $t27 = $l5; if ($t26 < 0 || $t26 + 2 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f915($l0, $l1) {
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
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = f916($l3, 0, 0);
$t2 = $t1;
if ($t2) { break 1; }
f255($l0, $l1);
break 2;
} while (false);
$l4 = ($l2 + 20) & 0xFFFFFFFF;
$t3 = $l1 + 553; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l5 = ord($__astroPHP_M[$t3]);
do {
$t4 = (($l3 & 255) !== 5);
if ($t4) { break 1; }
$t5 = $l5 & 4;
if ($t5) { break 1; }
$t6 = $l1 + 284; $t7 = 1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} while (false);
f836($l1, $l3, $l5);
f863(($l2 + 12) & 0xFFFFFFFF, $l1, 4);
$t8 = $l0 + 20; $t9 = 4294967295; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l4; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 16; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f916($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = f877($l0);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
do {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l1 = (int)((($l0 & 255) === 88));
$t3 = $l1;
if ($t3) { break 2; }
$t4 = $l2;
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 2; }
$l1 = 0;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
return (int)((($l0 & 255) === 5));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f917($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f906(($l4 + 24) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t0 = (($l3 & 255) > 12);
if ($t0) { break 1; }
f283($l1, 25);
f918(($l4 + 16) & 0xFFFFFFFF, $l1, 13);
$t1 = $l4 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
do {
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l6 = ord($__astroPHP_M[$t2]);
$t3 = ($l6 !== 31);
if ($t3) { break 1; }
$t4 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f919(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
$l3 = $t6;
break 3;
} while (false);
$t7 = $l1 + 548; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l8 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l1 < 44);
if ($t11) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t12 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l1 < (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l3 + 16; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
$t16 = f2853($l8, 4, 44);
$l1 = $t16;
$t17 = ($l1 === 0);
if ($t17) { break 5; }
} while (false);
$t18 = $l1 + 4; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 24; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 8; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l4 + 32; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 16; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l4 + 40; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 24; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l1 + 40; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 36; $t34 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 32; $t36 = $l6; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$l3 = 31;
break 3;
} while (false);
$t37 = $l4 + 24; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l4 + 28; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = f920(unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1]);
$l3 = $t39;
} while (false);
f271(($l4 + 8) & 0xFFFFFFFF, $l1, $l3);
$t40 = $l4 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l4 + 8; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l3 = ord($__astroPHP_M[$t41]);
} while (false);
$t42 = $l0; $t43 = $l3; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = $l0 + 4; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f918($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = (($l5 & 255) !== 166);
if ($t2) { break 1; }
$t3 = $l1 + 553; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (ord($__astroPHP_M[$t3])) & 1;
if ($t4) { break 2; }
} while (false);
$t5 = $l1 + 206; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l6 = ord($__astroPHP_M[$t5]);
f874(($l3 + 16) & 0xFFFFFFFF, $l1, $l4);
$t6 = $l3 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 28; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l8 = ord($__astroPHP_M[$t9]);
$t10 = $l3 + 24; $t11 = $l8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
$t12 = ($l6 === 0);
if ($t12) { break 2; }
f885(($l3 + 24) & 0xFFFFFFFF);
$t13 = $l3 + 28; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l3 + 24; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l8 = ord($__astroPHP_M[$t14]);
break 2;
} while (false);
f917(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, $l2);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l8 = ord($__astroPHP_M[$t16]);
} while (false);
f922($l3, $l1, $l4, $l8, $l7, (int)((($l5 & 255) === 110)), $l2);
$t17 = $l3; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l1 = ord($__astroPHP_M[$t17]);
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 4; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = $l1; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f919($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070636, 51);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f920($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1075671, 29);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f921($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073726, 57);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f922($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l7 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l7 + 44; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l7 + 40; $t3 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t4 = f787($l1);
$l9 = $t4;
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
$t5 = $l1 + 540; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f2792(unpack('V', $__astroPHP_M, $t5)[1]);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l10 = 13;
do {
$l11 = $l9 & 255;
$t8 = ($l11 + 4294967204) & 0xFFFFFFFF;
if ($t8 === 0) { break 13; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 17; } elseif ($t8 === 3) { break 17; } elseif ($t8 === 4) { break 17; } elseif ($t8 === 5) { break 4; } elseif ($t8 === 6) { break 17; } elseif ($t8 === 7) { break 17; } elseif ($t8 === 8) { break 17; } elseif ($t8 === 9) { break 17; } elseif ($t8 === 10) { break 17; } elseif ($t8 === 11) { break 17; } elseif ($t8 === 12) { break 5; } elseif ($t8 === 13) { break 5; } elseif ($t8 === 14) { break 14; } elseif ($t8 === 15) { break 12; } elseif ($t8 === 16) { break 17; } elseif ($t8 === 17) { break 17; } elseif ($t8 === 18) { break 17; } elseif ($t8 === 19) { break 14; } elseif ($t8 === 20) { break 6; } elseif ($t8 === 21) { break 17; } elseif ($t8 === 22) { break 17; } elseif ($t8 === 23) { break 5; } elseif ($t8 === 24) { break 5; } elseif ($t8 === 25) { break 7; } elseif ($t8 === 26) { break 17; } elseif ($t8 === 27) { break 8; } elseif ($t8 === 28) { break 9; } elseif ($t8 === 29) { break 17; } elseif ($t8 === 30) { break 17; } elseif ($t8 === 31) { break 6; } elseif ($t8 === 32) { break 17; } elseif ($t8 === 33) { break 17; } elseif ($t8 === 34) { break 17; } elseif ($t8 === 35) { break 10; } elseif ($t8 === 36) { break 17; } elseif ($t8 === 37) { break 17; } elseif ($t8 === 38) { break 14; } elseif ($t8 === 39) { break 17; } elseif ($t8 === 40) { break 17; } elseif ($t8 === 41) { break 17; } elseif ($t8 === 42) { break 17; } elseif ($t8 === 43) { break 11; } elseif ($t8 === 44) { break 17; } elseif ($t8 === 45) { break 11; } elseif ($t8 === 46) { break 11; } elseif ($t8 === 47) { break 17; } elseif ($t8 === 48) { break 17; } elseif ($t8 === 49) { break 7; } elseif ($t8 === 50) { break 17; } elseif ($t8 === 51) { break 7; } elseif ($t8 === 52) { break 15; } else { break 1; }
} while (false);
$t9 = ((($l11 + 4294967271) & 0xFFFFFFFF) < 2);
if ($t9) { break 13; }
$t10 = ($l11 === 50);
if ($t10) { break 13; }
$t11 = ($l11 === 69);
if ($t11) { break 13; }
break 16;
} while (false);
$l10 = 13;
do {
$l11 = $l9 & 255;
$t12 = ($l11 + 4294967204) & 0xFFFFFFFF;
if ($t12 === 0) { break 12; } elseif ($t12 === 1) { break 2; } elseif ($t12 === 2) { break 16; } elseif ($t12 === 3) { break 16; } elseif ($t12 === 4) { break 16; } elseif ($t12 === 5) { break 3; } elseif ($t12 === 6) { break 16; } elseif ($t12 === 7) { break 16; } elseif ($t12 === 8) { break 16; } elseif ($t12 === 9) { break 16; } elseif ($t12 === 10) { break 16; } elseif ($t12 === 11) { break 16; } elseif ($t12 === 12) { break 4; } elseif ($t12 === 13) { break 4; } elseif ($t12 === 14) { break 13; } elseif ($t12 === 15) { break 13; } elseif ($t12 === 16) { break 16; } elseif ($t12 === 17) { break 16; } elseif ($t12 === 18) { break 16; } elseif ($t12 === 19) { break 13; } elseif ($t12 === 20) { break 5; } elseif ($t12 === 21) { break 16; } elseif ($t12 === 22) { break 16; } elseif ($t12 === 23) { break 4; } elseif ($t12 === 24) { break 4; } elseif ($t12 === 25) { break 6; } elseif ($t12 === 26) { break 16; } elseif ($t12 === 27) { break 7; } elseif ($t12 === 28) { break 8; } elseif ($t12 === 29) { break 16; } elseif ($t12 === 30) { break 16; } elseif ($t12 === 31) { break 5; } elseif ($t12 === 32) { break 16; } elseif ($t12 === 33) { break 16; } elseif ($t12 === 34) { break 16; } elseif ($t12 === 35) { break 9; } elseif ($t12 === 36) { break 16; } elseif ($t12 === 37) { break 16; } elseif ($t12 === 38) { break 13; } elseif ($t12 === 39) { break 16; } elseif ($t12 === 40) { break 16; } elseif ($t12 === 41) { break 16; } elseif ($t12 === 42) { break 16; } elseif ($t12 === 43) { break 10; } elseif ($t12 === 44) { break 16; } elseif ($t12 === 45) { break 10; } elseif ($t12 === 46) { break 10; } elseif ($t12 === 47) { break 16; } elseif ($t12 === 48) { break 16; } elseif ($t12 === 49) { break 6; } elseif ($t12 === 50) { break 16; } elseif ($t12 === 51) { break 6; } elseif ($t12 === 52) { break 14; } else { break 1; }
} while (false);
$t13 = ((($l11 + 4294967271) & 0xFFFFFFFF) < 2);
if ($t13) { break 12; }
$t14 = ($l11 === 50);
if ($t14) { break 12; }
$t15 = ($l11 === 69);
if ($t15) { break 12; }
break 15;
} while (false);
$l10 = 8;
break 11;
} while (false);
$l10 = 10;
break 10;
} while (false);
$l10 = 12;
break 9;
} while (false);
$l10 = 15;
break 8;
} while (false);
$l10 = 16;
break 7;
} while (false);
$l10 = 9;
break 6;
} while (false);
$l10 = 7;
break 5;
} while (false);
$l10 = 6;
break 4;
} while (false);
$l10 = 14;
break 3;
} while (false);
$t16 = (($l3 & 254) !== 32);
if ($t16) { break 2; }
$t17 = f923($l1);
$t18 = ($t17 === 0);
if ($t18) { break 2; }
f924(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
$t19 = $l7 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l4 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l7 + 8; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l3 = ord($__astroPHP_M[$t20]);
break 11;
} while (false);
$l10 = 11;
} while (false);
$t21 = ($l10 <= ($l6 & 255));
if ($t21) { break 3; }
do {
$l11 = $l9 & 255;
$t22 = ($l11 === 69);
if ($t22) { break 1; }
$t23 = ($l11 === 50);
if ($t23) { break 1; }
$t24 = ($l11 !== 25);
if ($t24) { break 3; }
$t25 = $l1 + 553; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = (((ord($__astroPHP_M[$t25])) & 1) === 0);
if ($t26) { break 4; }
break 3;
} while (false);
$t27 = $l1 + 297; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = (ord($__astroPHP_M[$t27])) & 1;
if ($t28) { break 3; }
f337($l1);
f323(($l7 + 32) & 0xFFFFFFFF, $l1);
$t29 = $l1 + 552; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l9 = ord($__astroPHP_M[$t29]);
$t30 = $l1 + 548; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l10 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l7 + 36; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l12 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l7 + 32; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l13 = ord($__astroPHP_M[$t32]);
do {
$t33 = ($l11 === 50);
if ($t33) { break 1; }
do {
$t34 = $l9 & 1;
if ($t34) { break 1; }
$t35 = f925($l2, $l10);
f306($l8, $t35);
} while (false);
do {
do {
$t36 = $l1 + 544; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l14 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l14 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l11 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l11 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l9 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l9 < 28);
if ($t39) { break 1; }
$l9 = (($l9 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t40 = $l11; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l9 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
$t42 = $l11 + 16; $t43 = $l9; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 2;
} while (false);
$t44 = f2853($l14, 4, 28);
$l9 = $t44;
$t45 = ($l9 === 0);
if ($t45) { break 10; }
} while (false);
$t46 = $l9 + 24; $t47 = 4294967295; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l9 + 20; $t49 = $l12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l9 + 16; $t51 = $l13; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l9 + 12; $t53 = $l4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l9 + 8; $t55 = $l3; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l9 + 4; $t57 = $l10; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l9; $t59 = $l2; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$l3 = 35;
$l4 = $l9;
break 10;
} while (false);
do {
$t60 = $l9 & 1;
if ($t60) { break 1; }
$t61 = f926($l2, $l10);
f306($l8, $t61);
} while (false);
do {
do {
$t62 = $l1 + 544; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l14 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l14 + 8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l11 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l11 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l9 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l9 < 28);
if ($t65) { break 1; }
$l9 = (($l9 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t66 = $l11; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ($l9 < (unpack('V', $__astroPHP_M, $t66)[1]));
if ($t67) { break 1; }
$t68 = $l11 + 16; $t69 = $l9; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
break 2;
} while (false);
$t70 = f2853($l14, 4, 28);
$l9 = $t70;
$t71 = ($l9 === 0);
if ($t71) { break 9; }
} while (false);
$t72 = $l9 + 24; $t73 = 4294967295; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l9 + 20; $t75 = $l12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l9 + 16; $t77 = $l13; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
$t78 = $l9 + 12; $t79 = $l4; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l9 + 8; $t81 = $l3; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l9 + 4; $t83 = $l10; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l9; $t85 = $l2; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l3 = 34;
$l4 = $l9;
break 9;
} while (false);
$l10 = 17;
$t86 = (($l6 & 255) > 17);
if ($t86) { break 2; }
} while (false);
f337($l1);
$t87 = $l1 + 296; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$l15 = ord($__astroPHP_M[$t87]);
f918(($l7 + 24) & 0xFFFFFFFF, $l1, $l10);
$t88 = $l7 + 28; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l12 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l7 + 24; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$l10 = ord($__astroPHP_M[$t89]);
do {
$l11 = $l9 & 255;
$t90 = ($l11 === 93);
if ($t90) { break 1; }
$t91 = ($l11 === 120);
if ($t91) { break 1; }
$t92 = ($l11 === 127);
if ($t92) { break 1; }
$t93 = f927($l9);
$t94 = ($t93 === 0);
if ($t94) { break 2; }
$t95 = $l1 + 548; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l14 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = f928($l9);
$l13 = $t96 & 255;
$t97 = $l5;
if ($t97) { break 6; }
$t98 = ($l13 !== 13);
if ($t98) { break 6; }
do {
do {
$l9 = $l3 & 255;
$t99 = ($l9 !== 13);
if ($t99) { break 1; }
$l9 = 1065728;
break 2;
} while (false);
$t100 = ($l9 !== 28);
if ($t100) { break 7; }
$l9 = 1065738;
} while (false);
f2577(($l7 + 16) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF);
$t101 = $l7 + 16; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l7 + 20; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = f929($l9, 5, unpack('V', $__astroPHP_M, $t101)[1], unpack('V', $__astroPHP_M, $t102)[1]);
f306($l8, $t103);
break 6;
} while (false);
$t104 = $l1 + 548; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l13 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = f930($l9);
$l14 = $t105 & 255;
$t106 = ($l14 !== 2);
if ($t106) { break 4; }
$t107 = (($l10 & 255) === 21);
if ($t107) { break 2; }
$t108 = $l5;
if ($t108) { break 4; }
$l9 = $l4;
$t109 = (($l3 & 255) !== 21);
if ($t109) { break 4; }
break 3;
} while (false);
$t110 = $l0 + 4; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0; $t113 = $l3; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
$__astroPHP_G0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
$l9 = $l12;
$t114 = (($l15 & 255) === 110);
if ($t114) { break 2; }
} while (false);
$t115 = $l9 + 28; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$t116 = ((ord($__astroPHP_M[$t115])) === 2);
if ($t116) { break 1; }
$t117 = f931($l2, $l13);
f306($l8, $t117);
} while (false);
do {
do {
$t118 = $l1 + 544; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l15 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = $l15 + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l11 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = $l11 + 16; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l9 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = ($l9 < 32);
if ($t121) { break 1; }
$l9 = (($l9 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t122 = $l11; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = ($l9 < (unpack('V', $__astroPHP_M, $t122)[1]));
if ($t123) { break 1; }
$t124 = $l11 + 16; $t125 = $l9; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
break 2;
} while (false);
$t126 = f2853($l15, 4, 32);
$l9 = $t126;
$t127 = ($l9 === 0);
if ($t127) { break 3; }
} while (false);
$t128 = $l9 + 28; $t129 = $l14; if ($t128 < 0 || $t128 + 1 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255);
$t130 = $l9 + 24; $t131 = 4294967295; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l9 + 20; $t133 = $l12; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l9 + 16; $t135 = $l10; if ($t134 < 0 || $t134 + 1 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255);
$t136 = $l9 + 12; $t137 = $l4; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l9 + 8; $t139 = $l3; if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255);
$t140 = $l9 + 4; $t141 = $l13; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l9; $t143 = $l2; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$l3 = 21;
$l4 = $l9;
break 3;
} while (false);
do {
do {
$t144 = $l1 + 544; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l15 = unpack('V', $__astroPHP_M, $t144)[1];
$t145 = $l15 + 8; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l11 = unpack('V', $__astroPHP_M, $t145)[1];
$t146 = $l11 + 16; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l9 = unpack('V', $__astroPHP_M, $t146)[1];
$t147 = ($l9 < 32);
if ($t147) { break 1; }
$l9 = (($l9 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t148 = $l11; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = ($l9 < (unpack('V', $__astroPHP_M, $t148)[1]));
if ($t149) { break 1; }
$t150 = $l11 + 16; $t151 = $l9; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
break 2;
} while (false);
$t152 = f2853($l15, 4, 32);
$l9 = $t152;
$t153 = ($l9 === 0);
if ($t153) { break 2; }
} while (false);
$t154 = $l9 + 28; $t155 = $l13; if ($t154 < 0 || $t154 + 1 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255);
$t156 = $l9 + 24; $t157 = 4294967295; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l9 + 20; $t159 = $l12; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l9 + 16; $t161 = $l10; if ($t160 < 0 || $t160 + 1 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255);
$t162 = $l9 + 12; $t163 = $l4; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l9 + 8; $t165 = $l3; if ($t164 < 0 || $t164 + 1 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255);
$t166 = $l9 + 4; $t167 = $l14; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l9; $t169 = $l2; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$l3 = 14;
$l4 = $l9;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t170 = $l7 + 44; $t171 = $l4; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l7 + 40; $t173 = $l3; if ($t172 < 0 || $t172 + 1 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f923($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
f337($l0);
$l2 = 1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = ($l3 === 130);
if ($t1) { break 1; }
$t2 = (((($l3 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t2) { break 1; }
$t3 = f1384($l0);
$l2 = $t3;
} while (false);
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f924($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroPHP_G0 - 240) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 232; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 224; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 236; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l6 = 1;
do {
do {
do {
$t7 = (($l3 & 255) + 4294967264) & 0xFFFFFFFF;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 2; } else { break 1; }
} while (false);
f2957(1068132, 223, 1068244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 2;
} while (false);
f286(($l5 + 224) & 0xFFFFFFFF, $l6, $l4);
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) !== 107);
if ($t9) { break 1; }
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
f346(($l5 + 48) & 0xFFFFFFFF, $l1);
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
f337($l1);
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l4 = ord($__astroPHP_M[$t12]);
$t13 = ($l4 === 130);
if ($t13) { break 3; }
$t14 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t14) { break 2; }
do {
$t15 = ($l4 !== 96);
if ($t15) { break 1; }
f1394(($l5 + 40) & 0xFFFFFFFF, $l1, $l6);
$t16 = $l5 + 40; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l4 = ord($__astroPHP_M[$t16]);
$t17 = ($l4 !== 255);
if ($t17) { break 5; }
} while (false);
__copy($__astroPHP_M, ($l5 + 144) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, 80);
f348($l1, ($l5 + 144) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t18 = $l5 + 228; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ((unpack('V', $__astroPHP_M, $t18)[1]) !== 1);
if ($t19) { break 1; }
f723(($l5 + 8) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF);
$t20 = $l5 + 8; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l3 = ord($__astroPHP_M[$t20]);
$t21 = ($l3 === 255);
if ($t21) { break 7; }
$t22 = $l5 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l6 = unpack('V', $__astroPHP_M, $t22)[1];
$l1 = 32;
do {
$t23 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ($t23 === 0) { break 4; } elseif ($t23 === 1) { break 3; } else { break 1; }
} while (false);
f2953(1063889, 40, 1068116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l1 + 548; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l6 = unpack('V', $__astroPHP_M, $t24)[1];
f2786(($l5 + 24) & 0xFFFFFFFF, $l2);
$t25 = $l5 + 56; $t26 = 4294967295; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 24; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l5 + 48; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 548; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
f2786(($l5 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t30)[1]);
$t31 = $l5 + 152; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 16; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l5 + 144; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l1 + 544; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = f812(unpack('V', $__astroPHP_M, $t36)[1], $l2, $l6, ($l5 + 48) & 0xFFFFFFFF, ($l5 + 224) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
$l6 = $t37;
} while (false);
$l1 = 33;
} while (false);
$t38 = $l0 + 4; $t39 = $l6; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l1; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$__astroPHP_G0 = ($l5 + 240) & 0xFFFFFFFF;
return;
} while (false);
f1399($l1, ($l5 + 224) & 0xFFFFFFFF, $l3, $l6);
$t42 = $l1 + 304; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l1 + 288; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l8 = unpack('P', $__astroPHP_M, $t43)[1];
$l3 = ($l8 & 0xFFFFFFFF);
$t44 = $l5 + 144; $t45 = ((unpack('V', $__astroPHP_M, $t42)[1]) + $l3) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 148; $t47 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l3) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
do {
$t48 = f693(($l5 + 144) & 0xFFFFFFFF, 1068060);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = f755($l1, $l6, 0);
f286(($l5 + 224) & 0xFFFFFFFF, 1, $t50);
break 5;
} while (false);
f1393($l5, $l1, $l6, 0);
$t51 = $l5 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
f286(($l5 + 224) & 0xFFFFFFFF, 1, unpack('V', $__astroPHP_M, $t51)[1]);
break 4;
} while (false);
f1399($l1, ($l5 + 224) & 0xFFFFFFFF, $l3, $l6);
$t52 = f751($l1, $l6, 0);
f286(($l5 + 224) & 0xFFFFFFFF, 2, $t52);
break 3;
} while (false);
$t53 = $l5 + 44; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l7 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l5 + 136; $t55 = $l4; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l5 + 140; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
f1399($l1, ($l5 + 224) & 0xFFFFFFFF, $l3, $l6);
f2577(($l5 + 32) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
$t58 = $l1 + 48; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l5 + 36; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l6 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 56; $t61 = ((unpack('V', $__astroPHP_M, $t58)[1]) + $l6) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
f761(($l5 + 144) & 0xFFFFFFFF, $l1);
$t62 = $l5 + 144; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$l8 = unpack('P', $__astroPHP_M, $t62)[1];
$t63 = $l5 + 152; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l1 + 296; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l1 + 288; $t67 = $l8; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l1 + 548; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
f286(($l5 + 224) & 0xFFFFFFFF, $l4, $l7);
break 2;
} while (false);
f2988(1068100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f376(($l5 + 48) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f925($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1069047, 4, 1069051, 67);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f926($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1080018, 4, 1080022, 64);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f927($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967204) & 0xFFFFFFFF;
$t0 = ($l0 > 31);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 2342055969;
if ($t1) { break 2; }
} while (false);
do {
$l0 = ($l1 + 4294967166) & 0xFFFFFFFF;
$t2 = ($l0 > 14);
if ($t2) { break 1; }
$t3 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 27041;
if ($t3) { break 2; }
} while (false);
$t4 = ((($l1 + 4294967271) & 0xFFFFFFFF) < 2);
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f928($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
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
$l2 = $l0 & 255;
$t2 = ($l2 + 4294967204) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 2; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 5; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 2; } elseif ($t2 === 8) { break 2; } elseif ($t2 === 9) { break 2; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 2; } elseif ($t2 === 12) { break 6; } elseif ($t2 === 13) { break 7; } elseif ($t2 === 14) { break 8; } elseif ($t2 === 15) { break 9; } elseif ($t2 === 16) { break 2; } elseif ($t2 === 17) { break 2; } elseif ($t2 === 18) { break 2; } elseif ($t2 === 19) { break 10; } elseif ($t2 === 20) { break 11; } elseif ($t2 === 21) { break 2; } elseif ($t2 === 22) { break 2; } elseif ($t2 === 23) { break 12; } elseif ($t2 === 24) { break 13; } elseif ($t2 === 25) { break 14; } elseif ($t2 === 26) { break 2; } elseif ($t2 === 27) { break 15; } elseif ($t2 === 28) { break 2; } elseif ($t2 === 29) { break 2; } elseif ($t2 === 30) { break 2; } elseif ($t2 === 31) { break 16; } else { break 1; }
} while (false);
do {
$t3 = ($l2 + 4294967166) & 0xFFFFFFFF;
if ($t3 === 0) { break 17; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 2; } elseif ($t3 === 4) { break 2; } elseif ($t3 === 5) { break 18; } elseif ($t3 === 6) { break 2; } elseif ($t3 === 7) { break 19; } elseif ($t3 === 8) { break 20; } elseif ($t3 === 9) { break 2; } elseif ($t3 === 10) { break 2; } elseif ($t3 === 11) { break 21; } elseif ($t3 === 12) { break 2; } elseif ($t3 === 13) { break 22; } elseif ($t3 === 14) { break 23; } else { break 1; }
} while (false);
$l0 = 20;
$t4 = ($l2 + 4294967271) & 0xFFFFFFFF;
if ($t4 === 0) { break 23; } elseif ($t4 === 1) { break 2; } else { break 1; }
} while (false);
$t5 = $l1 + 12; $t6 = 23; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; $t8 = ($l1 + 7) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f2957(1049191, ($l1 + 8) & 0xFFFFFFFF, 1080168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 21;
break 21;
} while (false);
$l0 = 19;
break 20;
} while (false);
$l0 = 18;
break 19;
} while (false);
$l0 = 0;
break 18;
} while (false);
$l0 = 2;
break 17;
} while (false);
$l0 = 7;
break 16;
} while (false);
$l0 = 4;
break 15;
} while (false);
$l0 = 5;
break 14;
} while (false);
$l0 = 9;
break 13;
} while (false);
$l0 = 1;
break 12;
} while (false);
$l0 = 3;
break 11;
} while (false);
$l0 = 12;
break 10;
} while (false);
$l0 = 17;
break 9;
} while (false);
$l0 = 8;
break 8;
} while (false);
$l0 = 6;
break 7;
} while (false);
$l0 = 14;
break 6;
} while (false);
$l0 = 15;
break 5;
} while (false);
$l0 = 16;
break 4;
} while (false);
$l0 = 11;
break 3;
} while (false);
$l0 = 10;
break 2;
} while (false);
$l0 = 13;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f929($l0, $l1, $l2, $l3) {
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
$t4 = f447(1073308, 36);
$l1 = $t4;
$t5 = $l4 + 28; $t6 = 14; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 24; $t8 = ($l4 + 4) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1058870, ($l4 + 24) & 0xFFFFFFFF);
$t9 = f2765($l1, ($l4 + 12) & 0xFFFFFFFF);
$t10 = f2628($t9, $l2, $l3);
$l1 = $t10;
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f930($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
do {
do {
$l0 = $l0 & 255;
$t2 = ($l0 !== 93);
if ($t2) { break 1; }
$l0 = 1;
break 2;
} while (false);
do {
do {
$t3 = ($l0 === 120);
if ($t3) { break 1; }
$t4 = ($l0 === 127);
if ($t4) { break 2; }
$t5 = $l1 + 12; $t6 = 23; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; $t8 = ($l1 + 7) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f2957(1049380, ($l1 + 8) & 0xFFFFFFFF, 1080200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
break 2;
} while (false);
$l0 = 2;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f931($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1068824, 60);
$t1 = f2633($t0, 1068884, 37);
$t2 = f2628($t1, $l0, $l1);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f932($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1079942, 4, 1079946, 68);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f933($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
f337($l1);
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l7 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 553; $t2 = $l7 | 1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
f830(($l6 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l6 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l6 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l9 = ord($__astroPHP_M[$t4]);
$t5 = $l1 + 553; $t6 = $l7; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
f283($l1, 131);
$t7 = $l1 + 548; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l10 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l11 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l11 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l7 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l1 < 32);
if ($t11) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t12 = $l7; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l1 < (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l7 + 16; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
$t16 = f2853($l11, 4, 32);
$l1 = $t16;
$t17 = $l1;
if ($t17) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l1 + 28; $t19 = $l5; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l1 + 24; $t21 = 4294967295; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 16; $t23 = $l9; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l1 + 12; $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 8; $t27 = $l3; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l1 + 4; $t29 = $l10; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1; $t31 = $l2; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 20; $t33 = $l8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 48; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$__astroPHP_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f934($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 166);
if ($t1) { break 1; }
f864(($l6 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 548; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l8 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l9 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l1 < 48);
if ($t6) { break 1; }
$l1 = (($l1 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t7 = $l9; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l1 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l9 + 16; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l8, 4, 48);
$l1 = $t11;
$t12 = ($l1 === 0);
if ($t12) { break 4; }
} while (false);
$t13 = $l1 + 12; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 8; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l1 + 4; $t18 = $l7; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l6 + 8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 16; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l6 + 16; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 24; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l6 + 24; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 32; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 44; $t31 = $l5; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l1 + 40; $t33 = 4294967295; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l5 = 49;
break 2;
} while (false);
f906(($l6 + 8) & 0xFFFFFFFF, $l1);
$t34 = $l1 + 548; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l7 = unpack('V', $__astroPHP_M, $t34)[1];
do {
do {
$t35 = $l1 + 544; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l8 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l8 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l9 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l9 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l1 < 48);
if ($t38) { break 1; }
$l1 = (($l1 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t39 = $l9; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ($l1 < (unpack('V', $__astroPHP_M, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l9 + 16; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
$t43 = f2853($l8, 4, 48);
$l1 = $t43;
$t44 = ($l1 === 0);
if ($t44) { break 3; }
} while (false);
$t45 = $l1 + 12; $t46 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 8; $t48 = $l3; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l1 + 4; $t50 = $l7; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1; $t52 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l6 + 8; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 16; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l6 + 16; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l1 + 24; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l6 + 24; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l1 + 32; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l1 + 44; $t63 = $l5; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
$t64 = $l1 + 40; $t65 = 4294967295; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l5 = 50;
} while (false);
$t66 = $l0 + 4; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0; $t69 = $l5; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$__astroPHP_G0 = ($l6 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f935($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1068732, 25);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1068757, 67);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

