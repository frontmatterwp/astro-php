<?php
namespace AstroPHP\Internal\Generated;
function f54($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t0 = $l2 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('V', $__astroPHP_M, $t0)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f109(($l2 + 28) & 0xFFFFFFFF, $l4, unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1]);
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l5 !== (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
f132($l0);
} while (false);
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = ((unpack('V', $__astroPHP_M, $t8)[1]) + (__mul32($l5, 20))) & 0xFFFFFFFF;
$t9 = $l2 + 44; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l6 + 16; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 36; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l6 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l2 + 28; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l6; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l0 + 8; $t19 = ($l5 + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l3 = ($l3 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t20 = $l1 + 92; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = f2793(unpack('V', $__astroPHP_M, $t20)[1]);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = f2540($l1);
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
f36($l0, ($l1 + 68) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f55($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 19; } elseif ($t1 === 2) { break 19; } elseif ($t1 === 3) { break 19; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 19; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 5; } elseif ($t1 === 8) { break 6; } elseif ($t1 === 9) { break 7; } elseif ($t1 === 10) { break 8; } elseif ($t1 === 11) { break 9; } elseif ($t1 === 12) { break 10; } elseif ($t1 === 13) { break 11; } elseif ($t1 === 14) { break 12; } elseif ($t1 === 15) { break 13; } elseif ($t1 === 16) { break 14; } elseif ($t1 === 17) { break 15; } elseif ($t1 === 18) { break 1; } elseif ($t1 === 19) { break 1; } elseif ($t1 === 20) { break 1; } elseif ($t1 === 21) { break 1; } elseif ($t1 === 22) { break 1; } elseif ($t1 === 23) { break 1; } elseif ($t1 === 24) { break 1; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 1; } elseif ($t1 === 27) { break 1; } elseif ($t1 === 28) { break 1; } elseif ($t1 === 29) { break 1; } elseif ($t1 === 30) { break 1; } elseif ($t1 === 31) { break 1; } elseif ($t1 === 32) { break 17; } elseif ($t1 === 33) { break 17; } elseif ($t1 === 34) { break 17; } elseif ($t1 === 35) { break 17; } elseif ($t1 === 36) { break 17; } elseif ($t1 === 37) { break 17; } elseif ($t1 === 38) { break 17; } elseif ($t1 === 39) { break 17; } elseif ($t1 === 40) { break 17; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 1; } elseif ($t1 === 49) { break 1; } elseif ($t1 === 50) { break 1; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 18; } elseif ($t1 === 65) { break 18; } elseif ($t1 === 66) { break 18; } elseif ($t1 === 67) { break 18; } elseif ($t1 === 68) { break 18; } elseif ($t1 === 69) { break 18; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f36($l0, ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF);
break 17;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
f55($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
break 16;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f33($l0, ((unpack('V', $__astroPHP_M, $t4)[1]) + 8) & 0xFFFFFFFF);
break 15;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
f56($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 11;
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
f56($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 10;
} while (false);
do {
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l3 = ord($__astroPHP_M[$t8]);
$t9 = ($l3 === 255);
if ($t9) { break 1; }
do {
$t10 = ($l3 !== 64);
if ($t10) { break 1; }
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f57($l0, ((unpack('V', $__astroPHP_M, $t11)[1]) + 8) & 0xFFFFFFFF);
break 2;
} while (false);
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) === 255);
if ($t13) { break 1; }
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t14 = $l1 + 24; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) === 255);
if ($t15) { break 1; }
f33($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 9;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
f33($l0, ($l3 + 8) & 0xFFFFFFFF);
f55($l0, ($l3 + 16) & 0xFFFFFFFF);
$l1 = ($l3 + 24) & 0xFFFFFFFF;
$t17 = $l3 + 24; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) !== 255);
if ($t18) { continue 8; }
break 11;
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = ((unpack('V', $__astroPHP_M, $t19)[1]) + 32) & 0xFFFFFFFF;
continue 7;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t21])) === 255);
if ($t22) { break 9; }
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
break 9;
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t24 = $l2 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = __mul32((unpack('V', $__astroPHP_M, $t24)[1]), 36);
$t25 = $l2 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = ((unpack('V', $__astroPHP_M, $t25)[1]) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t26 = ($l3 === 0);
if ($t26) { break 9; }
do {
$t27 = $l1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) === 255);
if ($t28) { break 1; }
f33($l0, $l1);
} while (false);
f36($l0, ($l1 + 8) & 0xFFFFFFFF);
$l3 = ($l3 + 4294967260) & 0xFFFFFFFF;
$l1 = ($l1 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
f33($l0, ((unpack('V', $__astroPHP_M, $t29)[1]) + 8) & 0xFFFFFFFF);
break 7;
} while (false);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l3 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
f36($l0, ((unpack('V', $__astroPHP_M, $t31)[1]) + 8) & 0xFFFFFFFF);
do {
$t32 = $l3 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l1 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l1 === 0);
if ($t33) { break 1; }
do {
$t34 = $l1 + 16; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = ((ord($__astroPHP_M[$t34])) === 255);
if ($t35) { break 1; }
f58($l0, ($l1 + 16) & 0xFFFFFFFF);
$t36 = $l1 + 24; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l4 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l4 === 0);
if ($t37) { break 1; }
f39($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t38 = $l1 + 32; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
f36($l0, ((unpack('V', $__astroPHP_M, $t38)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$t39 = $l3 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l1 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l1 === 0);
if ($t40) { break 6; }
f36($l0, ($l1 + 8) & 0xFFFFFFFF);
break 6;
} while (false);
$t41 = $l1 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f59($l0, $l1);
break 2;
} while (false);
f60($l0, $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f56($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f57($l0, ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
f61($l0, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f57($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroPHP_M, $t0)[1]), 36);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = ((unpack('V', $__astroPHP_M, $t1)[1]) + 20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f58($l0, ($l1 + 4294967284) & 0xFFFFFFFF);
do {
$t3 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l4 === 0);
if ($t4) { break 1; }
f39($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) === 255);
if ($t6) { break 2; }
f33($l0, $l1);
break 2;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 4294967260) & 0xFFFFFFFF;
$l1 = ($l1 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f58($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 4; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
f2604($l2, ($l3 + 8) & 0xFFFFFFFF);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = ((unpack('V', $__astroPHP_M, $t3)[1]) << (5 & 31)) & 0xFFFFFFFF;
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t5 = ($l4 === 0);
if ($t5) { break 2; }
f37($l0, ($l1 + 8) & 0xFFFFFFFF);
f58($l0, ($l1 + 16) & 0xFFFFFFFF);
$l4 = ($l4 + 4294967264) & 0xFFFFFFFF;
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l3 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 3; }
break 4;
} while (false);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
f2604(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = ((unpack('V', $__astroPHP_M, $t9)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t11 = ($l1 === 0);
if ($t11) { break 1; }
$t12 = ($l4 === 0);
if ($t12) { break 1; }
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 255);
if ($t14) { break 2; }
f58($l0, $l1);
break 2;
} while (false);
$t15 = $l3 + 24; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1;
if ($t16) { break 5; }
break 4;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
f58($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f59($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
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
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 9; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 7; } else { break 1; }
} while (false);
f57($l0, ($l3 + 8) & 0xFFFFFFFF);
break 9;
} while (false);
f38($l0, $l3, $l3);
break 8;
} while (false);
f30($l0, $l3);
break 7;
} while (false);
do {
$t3 = $l3 + 36; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
f32($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
f39($l0, ($l3 + 40) & 0xFFFFFFFF);
break 6;
} while (false);
f70($l0, $l3);
break 5;
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = __mul32((unpack('V', $__astroPHP_M, $t5)[1]), 28);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = ((unpack('V', $__astroPHP_M, $t6)[1]) + 16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t7 = ($l1 === 0);
if ($t7) { break 5; }
do {
$t8 = (($l3 + 4294967288) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) !== 3);
if ($t9) { break 1; }
$t10 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
f66($l0, unpack('V', $__astroPHP_M, $t10)[1]);
} while (false);
do {
$t11 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) === 255);
if ($t12) { break 1; }
f33($l0, $l3);
} while (false);
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
$l3 = ($l3 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l3 + 36; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) !== 2);
if ($t14) { break 3; }
$t15 = $l3 + 40; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
f35(((unpack('V', $__astroPHP_M, $t15)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
f48($l0, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t16 = $l3 + 44; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) === 2);
if ($t17) { break 2; }
$l1 = ($l3 + 44) & 0xFFFFFFFF;
$t18 = f2547($l1);
$t19 = $l1; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l1 = ord($__astroPHP_M[$t19]);
$t20 = ($l1 === 2);
if ($t20) { break 2; }
$t21 = $l3 + 48; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = (($l1 & 1) === 0);
if ($t22) { continue 1; }
break;
}
f48($l0, $l3);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f60($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } else { break 1; }
} while (false);
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 0);
if ($t4) { break 1; }
f2604(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l1 + 56; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 5; }
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (unpack('V', $__astroPHP_M, $t7)[1]) + 76; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 4; }
f2604(($l2 + 24) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
do {
do {
do {
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l3 = ord($__astroPHP_M[$t11]);
$t12 = $l3;
if ($t12 === 0) { break 5; } elseif ($t12 === 1) { break 5; } elseif ($t12 === 2) { break 5; } elseif ($t12 === 3) { break 5; } elseif ($t12 === 4) { break 5; } elseif ($t12 === 5) { break 5; } elseif ($t12 === 6) { break 5; } elseif ($t12 === 7) { break 5; } elseif ($t12 === 8) { break 5; } elseif ($t12 === 9) { break 5; } elseif ($t12 === 10) { break 5; } elseif ($t12 === 11) { break 5; } elseif ($t12 === 12) { break 5; } elseif ($t12 === 13) { break 5; } elseif ($t12 === 14) { break 5; } elseif ($t12 === 15) { break 5; } elseif ($t12 === 16) { break 5; } elseif ($t12 === 17) { break 5; } elseif ($t12 === 18) { break 5; } elseif ($t12 === 19) { break 5; } elseif ($t12 === 20) { break 5; } elseif ($t12 === 21) { break 5; } elseif ($t12 === 22) { break 5; } elseif ($t12 === 23) { break 5; } elseif ($t12 === 24) { break 5; } elseif ($t12 === 25) { break 5; } elseif ($t12 === 26) { break 5; } elseif ($t12 === 27) { break 5; } elseif ($t12 === 28) { break 5; } elseif ($t12 === 29) { break 5; } elseif ($t12 === 30) { break 5; } elseif ($t12 === 31) { break 5; } elseif ($t12 === 32) { break 5; } elseif ($t12 === 33) { break 5; } elseif ($t12 === 34) { break 5; } elseif ($t12 === 35) { break 5; } elseif ($t12 === 36) { break 5; } elseif ($t12 === 37) { break 5; } elseif ($t12 === 38) { break 5; } elseif ($t12 === 39) { break 5; } elseif ($t12 === 40) { break 1; } elseif ($t12 === 41) { break 1; } elseif ($t12 === 42) { break 1; } elseif ($t12 === 43) { break 1; } elseif ($t12 === 44) { break 1; } elseif ($t12 === 45) { break 1; } elseif ($t12 === 46) { break 1; } elseif ($t12 === 47) { break 1; } elseif ($t12 === 48) { break 5; } elseif ($t12 === 49) { break 5; } elseif ($t12 === 50) { break 5; } elseif ($t12 === 51) { break 1; } elseif ($t12 === 52) { break 1; } elseif ($t12 === 53) { break 1; } elseif ($t12 === 54) { break 1; } elseif ($t12 === 55) { break 1; } elseif ($t12 === 56) { break 1; } elseif ($t12 === 57) { break 1; } elseif ($t12 === 58) { break 1; } elseif ($t12 === 59) { break 1; } elseif ($t12 === 60) { break 1; } elseif ($t12 === 61) { break 1; } elseif ($t12 === 62) { break 1; } elseif ($t12 === 63) { break 1; } elseif ($t12 === 64) { break 2; } elseif ($t12 === 65) { break 3; } elseif ($t12 === 66) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f38($l0, unpack('V', $__astroPHP_M, $t13)[1], $l1);
break 6;
} while (false);
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
f30($l0, unpack('V', $__astroPHP_M, $t14)[1]);
break 5;
} while (false);
$t15 = $l1 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
f70($l0, unpack('V', $__astroPHP_M, $t15)[1]);
break 4;
} while (false);
do {
do {
$t16 = $l3;
if ($t16 === 0) { break 2; } elseif ($t16 === 1) { break 2; } elseif ($t16 === 2) { break 2; } elseif ($t16 === 3) { break 2; } elseif ($t16 === 4) { break 2; } elseif ($t16 === 5) { break 2; } elseif ($t16 === 6) { break 2; } elseif ($t16 === 7) { break 2; } elseif ($t16 === 8) { break 2; } elseif ($t16 === 9) { break 2; } elseif ($t16 === 10) { break 2; } elseif ($t16 === 11) { break 2; } elseif ($t16 === 12) { break 2; } elseif ($t16 === 13) { break 2; } elseif ($t16 === 14) { break 2; } elseif ($t16 === 15) { break 2; } elseif ($t16 === 16) { break 2; } elseif ($t16 === 17) { break 2; } elseif ($t16 === 18) { break 2; } elseif ($t16 === 19) { break 2; } elseif ($t16 === 20) { break 2; } elseif ($t16 === 21) { break 2; } elseif ($t16 === 22) { break 2; } elseif ($t16 === 23) { break 2; } elseif ($t16 === 24) { break 2; } elseif ($t16 === 25) { break 2; } elseif ($t16 === 26) { break 2; } elseif ($t16 === 27) { break 2; } elseif ($t16 === 28) { break 2; } elseif ($t16 === 29) { break 2; } elseif ($t16 === 30) { break 2; } elseif ($t16 === 31) { break 2; } elseif ($t16 === 32) { break 2; } elseif ($t16 === 33) { break 2; } elseif ($t16 === 34) { break 2; } elseif ($t16 === 35) { break 2; } elseif ($t16 === 36) { break 2; } elseif ($t16 === 37) { break 2; } elseif ($t16 === 38) { break 2; } elseif ($t16 === 39) { break 2; } elseif ($t16 === 40) { break 1; } elseif ($t16 === 41) { break 1; } elseif ($t16 === 42) { break 1; } elseif ($t16 === 43) { break 1; } elseif ($t16 === 44) { break 1; } elseif ($t16 === 45) { break 1; } elseif ($t16 === 46) { break 1; } elseif ($t16 === 47) { break 1; } elseif ($t16 === 48) { break 2; } elseif ($t16 === 49) { break 2; } elseif ($t16 === 50) { break 2; } else { break 1; }
} while (false);
f2988(1061484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((ord($__astroPHP_M[$t18])) === 31);
if ($t19) { break 1; }
f59($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
f2604(($l2 + 40) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t20 = $l1 + 64; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l1 === 0);
if ($t21) { break 2; }
f2604(($l2 + 32) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
f33($l0, ((unpack('V', $__astroPHP_M, $t22)[1]) + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f61($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
f67($l0, $l1);
break 3;
} while (false);
do {
do {
do {
$t2 = (($l3 & 62) !== 8);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$l1 = ($l4 + 8) & 0xFFFFFFFF;
$t4 = (($l3 & 255) !== 8);
if ($t4) { break 2; }
f2604($l2, $l1);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = ((unpack('V', $__astroPHP_M, $t5)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t7 = ($l1 === 0);
if ($t7) { break 4; }
$t8 = ($l3 === 0);
if ($t8) { break 4; }
do {
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) === 255);
if ($t10) { break 1; }
f73($l0, $l1);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1061468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = ((unpack('V', $__astroPHP_M, $t11)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t13 = ($l3 === 0);
if ($t13) { break 2; }
$t14 = $l1 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
do {
do {
$t15 = $l1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) !== 1);
if ($t16) { break 1; }
f37($l0, ($l5 + 8) & 0xFFFFFFFF);
f73($l0, ($l5 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = $l5 + 36; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) === 255);
if ($t18) { break 1; }
f33($l0, ($l5 + 36) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l4 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 2; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f62($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
f34($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
f49($l0, ($l1 + 20) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f63($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t2 = ($l2 !== 48);
if ($t2) { break 1; }
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f64($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('V', $__astroPHP_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$l5 = ($l4 + 8) & 0xFFFFFFFF;
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5) { break 1; }
f37($l0, $l5);
$l5 = ($l4 + 16) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
f33($l0, $l5);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f65($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = ((unpack('V', $__astroPHP_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l1 === 0);
if ($t2) { break 2; }
f33($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f66($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
f65($l0, ($l1 + 24) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f67($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } else { break 5; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f68($l0, unpack('V', $__astroPHP_M, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f68($l0, unpack('V', $__astroPHP_M, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f33($l0, ((unpack('V', $__astroPHP_M, $t4)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f69($l0, unpack('V', $__astroPHP_M, $t5)[1]);
return;
} while (false);
f63($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f68($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
f39($l0, ($l1 + 16) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f69($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f70($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
f32($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = __mul32((unpack('V', $__astroPHP_M, $t2)[1]), 24);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t4 = ($l4 === 0);
if ($t4) { break 1; }
f33($l0, ($l3 + 8) & 0xFFFFFFFF);
$t5 = $l3 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 2; }
f34($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t7 = $l1 + 56; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f46($l0, ((unpack('V', $__astroPHP_M, $t7)[1]) + 8) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967272) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f71($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 3);
if ($t1) { break 1; }
$l0 = ($l0 + 4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$l0 = ($l1 + 12) & 0xFFFFFFFF;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 1);
if ($t4) { continue 1; }
break;
}
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f72($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
f37($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
f32($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
f42($l0, $l2);
} while (false);
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f41($l0, unpack('V', $__astroPHP_M, $t4)[1]);
do {
$t5 = $l1 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l1 === 0);
if ($t6) { break 1; }
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f73($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
f61($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
return;
} while (false);
f61($l0, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f74($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$t0 = ($l1 < 2);
if ($t0) { break 1; }
do {
do {
do {
$t1 = $l0 + 32; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 28; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = (($l4 === $l5)) ? ((int)(((unpack('V', $__astroPHP_M, $t1)[1]) < (unpack('V', $__astroPHP_M, $t2)[1])))) : ((int)(($l4 < $l5)));
if ($t5) { break 1; }
$l4 = ($l0 + 52) & 0xFFFFFFFF;
$l5 = 2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t6 = ($l1 === $l5);
if ($t6) { break 5; }
$t7 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (($l4 + 4294967276) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = (($l4 + 4294967292) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = (($l4 + 4294967272) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = (($l6 === $l7)) ? ((int)(((unpack('V', $__astroPHP_M, $t7)[1]) < (unpack('V', $__astroPHP_M, $t8)[1])))) : ((int)(($l6 < $l7)));
if ($t11) { break 3; }
$l4 = ($l4 + 20) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l0 + 28) & 0xFFFFFFFF;
$l5 = 2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = ($l1 === $l5);
if ($t12) { break 3; }
$t13 = (($l4 + 24) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = (($l4 + 4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = ($l4 + 20) & 0xFFFFFFFF;
$t15 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = (((($l6 === $l4)) ? ((int)(((unpack('V', $__astroPHP_M, $t13)[1]) < (unpack('V', $__astroPHP_M, $t14)[1])))) : ((int)(($l6 < $l4)))) !== 1);
if ($t17) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f75($l0, $l1, 0, (((__clz32(($l1 | 1))) << (1 & 31)) & 0xFFFFFFFF) ^ 62, $l2);
break 2;
} while (false);
$l6 = $l1 >> (1 & 31);
f76($l3, $l0, $l6, $l6, 1061008);
$l4 = 0;
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l7 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
f76($l3, ((($l0 + (__mul32($l1, 20))) & 0xFFFFFFFF) + (__mul32(((0 - $l6) & 0xFFFFFFFF), 20))) & 0xFFFFFFFF, $l6, $l6, 1061024);
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = ((((__mul32($l6, 20)) + (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF) + 4294967276) & 0xFFFFFFFF;
$t21 = $l3 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l2 = unpack('V', $__astroPHP_M, $t21)[1];
$l0 = (int)(((($l6 + 4294967295) & 0xFFFFFFFF) < $l2));
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t22 = ($l6 === $l4);
if ($t22) { break 3; }
$t23 = ($l7 === $l4);
if ($t23) { break 2; }
do {
$t24 = ($l0 === 0);
if ($t24) { break 1; }
f2834($l5, $l1, 5);
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967276) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f2967((($l4 ^ 4294967295) + $l6) & 0xFFFFFFFF, $l2, 1061056);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l7, $l7, 1061040);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f75($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
$t0 = ($l1 < 33);
if ($t0) { break 1; }
do {
$t1 = ($l3 !== 4294967295);
if ($t1) { break 1; }
f84($l0, $l1, $l0);
break 3;
} while (false);
$l6 = $l1 >> (3 & 31);
$l7 = ($l0 + (__mul32($l6, 140))) & 0xFFFFFFFF;
$l8 = ($l0 + (__mul32($l6, 80))) & 0xFFFFFFFF;
do {
do {
$t2 = ($l1 < 64);
if ($t2) { break 1; }
$t3 = f77($l0, $l8, $l7, $l6, $l4);
$l6 = $t3;
break 2;
} while (false);
$l6 = $l0;
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l8 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l10 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l11 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l8 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l12 = unpack('V', $__astroPHP_M, $t7)[1];
$l13 = (($l11 === $l12)) ? ((int)(($l9 < $l10))) : ((int)(($l11 < $l12)));
$t8 = $l7 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l14 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l7 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (int)(($l9 < $l14));
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
$t11 = ($l13 !== ((($l11 === $l9)) ? $t10 : ((int)(($l11 < $l9)))));
if ($t11) { break 1; }
$l6 = ($l13 ^ ((($l12 === $l9)) ? ((int)(($l10 < $l14))) : ((int)(($l12 < $l9))))) ? $l7 : $l8;
} while (false);
$l8 = ($l6 - $l0) & 0xFFFFFFFF;
$l7 = __divu($l8, 20);
$t12 = $l2;
if ($t12) { break 3; }
break 4;
} while (false);
f80($l0, $l1, $l4);
} while (false);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l8 = ($l0 + $l8) & 0xFFFFFFFF;
$t14 = $l8 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l8 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l8 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = (($l6 === $l8)) ? ((int)(((unpack('V', $__astroPHP_M, $t13)[1]) < (unpack('V', $__astroPHP_M, $t14)[1])))) : ((int)(($l6 < $l8)));
if ($t17) { break 1; }
$t18 = $l5; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = f89($l0, $l1, $l7, $l5);
$l7 = $t20;
$l2 = ($l7 + 1) & 0xFFFFFFFF;
do {
$t21 = ($l7 >= $l1);
if ($t21) { break 1; }
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
$l0 = ($l0 + (__mul32($l2, 20))) & 0xFFFFFFFF;
$l2 = 0;
break 3;
} while (false);
f2958($l2, $l1, $l1, 1060944);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = f90($l0, $l1, $l7, $l4);
f76($l5, $l0, $l1, $t22, 1060960);
$t23 = $l5 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l8 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l5 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l5 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
f76($l5, unpack('V', $__astroPHP_M, $t25)[1], unpack('V', $__astroPHP_M, $t26)[1], 1, 1060976);
$t27 = $l5 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ((unpack('V', $__astroPHP_M, $t27)[1]) === 0);
if ($t28) { break 3; }
$t29 = $l5 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l5 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l0 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l6 = unpack('V', $__astroPHP_M, $t31)[1];
f75($l8, $l7, $l2, $l3, $l4);
$l2 = $l6;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967(0, 0, 1060992);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f76($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
f2957(1061380, 19, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = ($l1 + (__mul32($l3, 20))) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f77($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = (($l3 & 536870904) === 0);
if ($t0) { break 1; }
$l3 = $l3 >> (3 & 31);
$l5 = __mul32($l3, 80);
$l6 = __mul32($l3, 140);
$t1 = f77($l0, ($l0 + $l5) & 0xFFFFFFFF, ($l0 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t1;
$t2 = f77($l1, ($l1 + $l5) & 0xFFFFFFFF, ($l1 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l1 = $t2;
$t3 = f77($l2, ($l2 + $l5) & 0xFFFFFFFF, ($l2 + $l6) & 0xFFFFFFFF, $l3, $l4);
$l2 = $t3;
} while (false);
do {
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$l7 = (($l3 === $l4)) ? ((int)(($l5 < $l6))) : ((int)(($l3 < $l4)));
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (int)(($l5 < $l8));
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$t11 = ($l7 !== ((($l3 === $l5)) ? $t10 : ((int)(($l3 < $l5)))));
if ($t11) { break 1; }
$l0 = ($l7 ^ ((($l4 === $l5)) ? ((int)(($l6 < $l8))) : ((int)(($l4 < $l5))))) ? $l2 : $l1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f78($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (($l1 + 4294967284) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = (((($l4 === $l5)) ? ((int)(($l3 < (unpack('V', $__astroPHP_M, $t1)[1])))) : ((int)(($l4 < $l5)))) !== 1);
if ($t4) { break 1; }
$l5 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t5 = $l1 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l8 = unpack('P', $__astroPHP_M, $t6)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l5;
$t7 = (($l1 + 28) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (($l1 + 48) & 0xFFFFFFFF); $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = (($l1 + 20) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = (($l1 + 40) & 0xFFFFFFFF); $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$l5 = ($l1 + 12) & 0xFFFFFFFF;
$t13 = $l5; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = (($l1 + 32) & 0xFFFFFFFF); $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = ($l5 === $l0);
if ($t16) { break 2; }
$l5 = ($l1 + 4294967276) & 0xFFFFFFFF;
$t17 = (($l1 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l7 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = (($l4 === $l7)) ? ((int)(($l3 < (unpack('V', $__astroPHP_M, $t17)[1])))) : ((int)(($l4 < $l7)));
if ($t19) { continue 1; }
break;
}
} while (false);
$t20 = (($l1 + 28) & 0xFFFFFFFF); $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = (($l1 + 24) & 0xFFFFFFFF); $t23 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = (($l1 + 20) & 0xFFFFFFFF); $t25 = $l4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = (($l1 + 12) & 0xFFFFFFFF); $t27 = $l8; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f79($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$t0 = $l0 + 72; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 68; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 48; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$l4 = (($l3 === $l4)) ? ((int)(((unpack('V', $__astroPHP_M, $t0)[1]) < (unpack('V', $__astroPHP_M, $t1)[1])))) : ((int)(($l3 < $l4)));
$l5 = ($l0 + (($l4) ? 40 : 60)) & 0xFFFFFFFF;
$t4 = $l0 + 32; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 28; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$l6 = (($l3 === $l6)) ? ((int)(((unpack('V', $__astroPHP_M, $t4)[1]) < (unpack('V', $__astroPHP_M, $t5)[1])))) : ((int)(($l3 < $l6)));
$l3 = ($l0 + (__mul32(($l6 ^ 1), 20))) & 0xFFFFFFFF;
$l4 = ($l0 + (($l4) ? 60 : 40)) & 0xFFFFFFFF;
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = ($l0 + (__mul32($l6, 20))) & 0xFFFFFFFF;
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l4 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$l8 = (($l6 === $l7)) ? ((int)(((unpack('V', $__astroPHP_M, $t8)[1]) < (unpack('V', $__astroPHP_M, $t9)[1])))) : ((int)(($l6 < $l7)));
$t12 = $l5 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l3 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l5 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l3 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$l9 = (($l6 === $l7)) ? ((int)(((unpack('V', $__astroPHP_M, $t12)[1]) < (unpack('V', $__astroPHP_M, $t13)[1])))) : ((int)(($l6 < $l7)));
$l6 = ($l9) ? $l5 : (($l8) ? $l3 : $l4);
$t16 = $l6 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l10 = unpack('V', $__astroPHP_M, $t16)[1];
$l7 = ($l8) ? $l0 : (($l9) ? $l4 : $l3);
$t17 = $l7 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l11 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l6 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l12 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l7 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l13 = unpack('V', $__astroPHP_M, $t19)[1];
$l0 = ($l8) ? $l4 : $l0;
$t20 = $l0 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 16; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 8; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 8; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l0; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l1; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$l4 = (($l12 === $l13)) ? ((int)(($l10 < $l11))) : ((int)(($l12 < $l13)));
$l0 = ($l4) ? $l6 : $l7;
$t29 = $l0 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 36; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 28; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l0; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 20; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$l0 = ($l4) ? $l7 : $l6;
$t38 = $l0 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l1 + 56; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 8; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l1 + 48; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l0; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l1 + 40; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$l0 = ($l9) ? $l3 : $l5;
$t47 = $l0; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 60; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 68; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 76; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f80($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 960) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f81($l0, $l1, $l3, 48, $l3);
$__astroPHP_G0 = ($l3 + 960) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f81($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
$t0 = ($l1 < 2);
if ($t0) { break 1; }
do {
$t1 = ($l3 < (($l1 + 16) & 0xFFFFFFFF));
if ($t1) { break 1; }
$l6 = 1;
$l7 = $l1 >> (1 & 31);
$l8 = __mul32($l7, 20);
$l3 = ($l2 + $l8) & 0xFFFFFFFF;
$l8 = ($l0 + $l8) & 0xFFFFFFFF;
do {
do {
$t2 = ($l1 <= 7);
if ($t2) { break 1; }
f79($l0, $l2, $l3);
f79($l8, $l3, $l3);
$l6 = 4;
break 2;
} while (false);
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 8; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l0; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l3; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l8 + 8; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l3 + 8; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l8 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 16; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$l9 = 0;
$t21 = $l5 + 8; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l10 = (0 - $l6) & 0xFFFFFFFF;
$l3 = __mul32($l6, 20);
$l11 = ($l2 + $l3) & 0xFFFFFFFF;
$l12 = ($l0 + $l3) & 0xFFFFFFFF;
$t23 = $l5 + 12; $t24 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l13 = ($l1 - $l7) & 0xFFFFFFFF;
$l14 = ($l5 + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t25 = ($l9 === 2);
if ($t25) { break 1; }
$t26 = (($l14 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$l8 = ($l3) ? $l13 : $l7;
$l15 = ($l10 + ((($l8 > $l6)) ? $l8 : $l6)) & 0xFFFFFFFF;
$l16 = __mul32($l3, 20);
$l3 = ($l11 + $l16) & 0xFFFFFFFF;
$l8 = ($l12 + $l16) & 0xFFFFFFFF;
$l16 = ($l2 + $l16) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t27 = ($l15 === 0);
if ($t27) { break 3; }
$t28 = $l8 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l3 + 16; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l8 + 8; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 8; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l8; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l3; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
f78($l16, $l3, $l3);
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 20) & 0xFFFFFFFF;
$l8 = ($l8 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f82($l2, $l1, $l0, $l3);
break 4;
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

