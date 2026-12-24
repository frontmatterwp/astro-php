<?php
namespace AstroPHP\Internal\Generated;
function f848($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$t1 = $l6 + 48; $t2 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l6 + 44; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l6 + 40; $t6 = 4294967295; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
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
f2953(1063889, 40, 1081712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l6 + 40; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 4294967295);
if ($t9) { break 2; }
$t10 = $l6 + 44; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l6 + 48; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f880(($l6 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1], $l5);
$t12 = $l6 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l6 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = unpack('V', $__astroPHP_M, $t13)[1];
break 5;
} while (false);
$l4 = 16;
break 3;
} while (false);
$t14 = $l6 + 48; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l6 + 44; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
break 3;
} while (false);
$l4 = 8;
} while (false);
f2580(($l6 + 32) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
$t16 = $l6 + 32; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l6 + 36; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
f522(($l6 + 24) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t16)[1], unpack('V', $__astroPHP_M, $t17)[1], 2, 1081664);
$t18 = $l6 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l6 + 28; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
f1476(($l6 + 16) & 0xFFFFFFFF, $l3, $l1, 45);
do {
$t20 = $l6 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l7 === 0);
if ($t21) { break 1; }
$t22 = $l6 + 20; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l2 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = f1474($l7, $l2, 43);
$l8 = $t23;
$l3 = ($l8) ? $l3 : $l7;
$l1 = ($l8) ? $l1 : $l2;
$l2 = 0;
} while (false);
f1611(($l6 + 68) & 0xFFFFFFFF, $l3, $l1, $l4);
do {
do {
$t24 = $l6 + 68; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l3 === 4294967294);
if ($t25) { break 1; }
$t26 = $l6 + 76; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l6 + 72; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l4 = unpack('V', $__astroPHP_M, $t27)[1];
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
$t31 = $l6 + 64; $t32 = $l2; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l6 + 60; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l6 + 56; $t36 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l6 + 52; $t38 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l6 + 80; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l6 + 76; $t42 = 1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l6 + 68; $t44 = 4294967297; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l6 + 88; $t46 = 22; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l6 + 84; $t48 = ($l6 + 52) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = f1296(($l6 + 68) & 0xFFFFFFFF, 1049605, ($l6 + 84) & 0xFFFFFFFF);
$t50 = $t49;
if ($t50) { break 2; }
$t51 = $l6 + 68; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l2 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l6 + 72; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l3 = unpack('V', $__astroPHP_M, $t52)[1];
do {
$t53 = $l6 + 52; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ((unpack('V', $__astroPHP_M, $t53)[1]) === 4294967295);
if ($t54) { break 1; }
f549(($l6 + 52) & 0xFFFFFFFF);
} while (false);
$l3 = ($l3 - $l2) & 0xFFFFFFFF;
break 3;
} while (false);
$t55 = $l6 + 72; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$t56 = $l6 + 68; $t57 = ord($__astroPHP_M[$t55]); if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
f2990(1065408, 43, ($l6 + 68) & 0xFFFFFFFF, 1065452, 1081680);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2990(1065408, 43, ($l6 + 95) & 0xFFFFFFFF, 1065532, 1081696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f541(($l6 + 40) & 0xFFFFFFFF);
$t58 = $l0 + 4; $t59 = $l3; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0; $t61 = $l2; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f849($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l9 & 0xFFFFFFFF);
$l4 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
$t1 = ($l4 > 6);
if ($t1) { break 1; }
$l10 = $l9 & 4294967296;
$t2 = $l1 + 304; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l9 = unpack('P', $__astroPHP_M, $t3)[1];
$l5 = ($l9 & 0xFFFFFFFF);
$l6 = ((unpack('V', $__astroPHP_M, $t2)[1]) + $l5) & 0xFFFFFFFF;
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
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== 1);
if ($t6) { break 1; }
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f852(unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1], $l5, $l7);
f267($l1, $t9);
$l11 = 0.0;
break 2;
} while (false);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l11 = unpack('e', $__astroPHP_M, $t10)[1];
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
$t12 = $l0 + 28; $t13 = $l5; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
$t14 = $l0 + 24; $t15 = 4294967295; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 20; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 16; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0 + 8; $t21 = $l11; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__stb($__astroPHP_M, $t20, pack('e', $t21));
$t22 = $l0; $t23 = $l9; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2953(1063889, 40, 1065564);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f850($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l5 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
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
f2953(1063889, 40, 1081808);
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
\AstroPHP\Internal\Budget::tick();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = __add64((__mul64($l6, 10)), ((ord($__astroPHP_M[$t4])) & 15));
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
\AstroPHP\Internal\Budget::tick();
$t6 = ($l2 === 0);
if ($t6) { break 2; }
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l7 = ord($__astroPHP_M[$t7]);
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
f522(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, 2, 1081744);
$t8 = $l5 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
do {
$t10 = $l4;
if ($t10) { break 1; }
$t11 = ($l2 > 64);
if ($t11) { break 6; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = ($l2 === 0);
if ($t12) { break 2; }
$t13 = $l1; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l6 = ($l6 << (1 & 63)) | ((ord($__astroPHP_M[$t13])) & 1);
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
\AstroPHP\Internal\Budget::tick();
$t15 = ($l2 === 0);
if ($t15) { break 2; }
$t16 = $l1; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l7 = ord($__astroPHP_M[$t16]);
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
f2967(1, $l2, 1081760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l1 + 1; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (((ord($__astroPHP_M[$t18])) | 32) === 111);
if ($t19) { break 9; }
f522(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, 1, 1081776);
$t20 = $l5 + 20; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l5 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
break 10;
} while (false);
f522(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, 2, 1081792);
$t22 = $l5 + 28; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l5 + 24; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l2 = unpack('V', $__astroPHP_M, $t23)[1];
do {
$t24 = $l4;
if ($t24) { break 1; }
$t25 = ($l1 > 16);
if ($t25) { break 6; }
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t26 = ($l1 === 0);
if ($t26) { break 2; }
$t27 = $l2; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l3 = ord($__astroPHP_M[$t27]);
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
\AstroPHP\Internal\Budget::tick();
$t29 = ($l2 === $l3);
if ($t29) { break 8; }
$t30 = $l2; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l1 = ord($__astroPHP_M[$t30]);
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
$t33 = $l5; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l5 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = f1425(unpack('V', $__astroPHP_M, $t33)[1], unpack('V', $__astroPHP_M, $t34)[1]);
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
\AstroPHP\Internal\Budget::tick();
$t42 = ($l2 === 0);
if ($t42) { break 2; }
$t43 = $l1; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l6 = ($l6 << (3 & 63)) | ((ord($__astroPHP_M[$t43])) & 7);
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
\AstroPHP\Internal\Budget::tick();
$t45 = ($l2 === 0);
if ($t45) { break 2; }
$t46 = $l1; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$l7 = ord($__astroPHP_M[$t46]);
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
$t49 = $l0; $t50 = 0; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0 + 8; $t52 = $l8; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__stb($__astroPHP_M, $t51, pack('e', $t52));
$__astroPHP_G0 = ($l5 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f851($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$t1 = $l4 + 28; $t2 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 24; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 20; $t6 = 4294967295; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
f673(($l4 + 20) & 0xFFFFFFFF, $l1, $l2, 95, 1, 0);
} while (false);
f2580(($l4 + 8) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
$t7 = $l4 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
f3012(($l4 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1]);
$l2 = 1;
do {
do {
$t9 = $l4 + 32; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) !== 1);
if ($t10) { break 1; }
$t11 = $l0 + 8; $t12 = 13; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = 1064989; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = $l4 + 40; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('e', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__stb($__astroPHP_M, $t16, pack('e', $t17));
$l2 = 0;
} while (false);
$t18 = $l0; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
f541(($l4 + 20) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f852($l0, $l1, $l2, $l3) {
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
f743(($l4 + 12) & 0xFFFFFFFF, 1048773, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f853($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f777(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l1 + 160; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
f264($l0, $l1);
break 2;
} while (false);
$t2 = $l2 + 29; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
$t3 = $l2 + 28; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = ord($__astroPHP_M[$t3]);
$t4 = $l1 + 304; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 308; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l17 = unpack('P', $__astroPHP_M, $t6)[1];
$l5 = ($l17 & 0xFFFFFFFF);
$l6 = ($l5 + 1) & 0xFFFFFFFF;
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
f757(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], $l6, $l7, 1065580);
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 304; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 308; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = ((__shru64($l17, 32)) & 0xFFFFFFFF);
f757(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1], $l10, $l11, 1065596);
$t12 = $l1 + 304; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l12 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l18 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l2 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l13 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l14 = unpack('V', $__astroPHP_M, $t15)[1];
f337($l1);
$l7 = ($l18 & 0xFFFFFFFF);
$l15 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
$l16 = 0;
do {
$t16 = $l3 & 1;
if ($t16) { break 1; }
$t17 = $l1 + 356; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (((ord($__astroPHP_M[$t17])) & 1) === 0);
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
$t22 = $l0 + 32; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 28; $t25 = $l7; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 24; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 20; $t29 = $l4; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = $l0 + 16; $t31 = $l16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 12; $t33 = $l8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 8; $t35 = $l9; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = $l17; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f854($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1071516, 4, 1071520, 75);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1071595, 44);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f855($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f856(($l2 + 44) & 0xFFFFFFFF, $l1, 27);
$t1 = f334($l1, 101);
$l4 = $t1;
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l14 = unpack('P', $__astroPHP_M, $t2)[1];
do {
do {
do {
do {
do {
$t3 = $l4;
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l15 = unpack('P', $__astroPHP_M, $t4)[1];
$l5 = 0;
$t5 = $l2 + 71; $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
f857(($l2 + 32) & 0xFFFFFFFF, $l1);
$l6 = ($l15 & 0xFFFFFFFF);
$t7 = $l2 + 32; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = $l2 + 36; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
f858(($l2 + 24) & 0xFFFFFFFF, $l1, $l6, ord($__astroPHP_M[$t7]), unpack('V', $__astroPHP_M, $t8)[1], ($l2 + 71) & 0xFFFFFFFF, 0);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
do {
do {
$t10 = $l2 + 24; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l7 = ord($__astroPHP_M[$t10]);
$t11 = ($l7 === 38);
if ($t11) { break 1; }
$l8 = $l4;
break 2;
} while (false);
$t12 = $l4 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l4 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l8 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l7 = ord($__astroPHP_M[$t14]);
} while (false);
$t15 = $l1 + 288; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l15 = unpack('P', $__astroPHP_M, $t15)[1];
do {
$t16 = $l1 + 296; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = (((((unpack('P', $__astroPHP_M, $t16)[1]) & 0xFFFFFFFF)) & 255) === 129);
if ($t17) { break 1; }
$l4 = ($l14 & 0xFFFFFFFF);
do {
do {
$t18 = f334($l1, 110);
$t19 = $t18;
if ($t19) { break 1; }
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l9 = unpack('V', $__astroPHP_M, $t20)[1];
$l10 = 0;
$l11 = 4;
$l12 = 0;
break 2;
} while (false);
$t21 = $l1 + 553; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l9 = ord($__astroPHP_M[$t21]);
$t22 = $l1 + 553; $t23 = $l9 | 1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
f308(($l2 + 72) & 0xFFFFFFFF, $l1, 133, 100, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$t24 = $l1 + 553; $t25 = $l9; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l2 + 72; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l11 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l2 + 76; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l10 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l2 + 80; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l12 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l2 + 84; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l9 = unpack('V', $__astroPHP_M, $t29)[1];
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
$t33 = $l2 + 20; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l1 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l2 + 16; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$l4 = ord($__astroPHP_M[$t34]);
break 4;
} while (false);
do {
$t35 = (((($l14 & 0xFFFFFFFF)) & 255) === 45);
if ($t35) { break 1; }
f337($l1);
$t36 = $l1 + 548; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = f860($l3, unpack('V', $__astroPHP_M, $t36)[1]);
f271(($l2 + 8) & 0xFFFFFFFF, $l1, $t37);
$t38 = $l2 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l1 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l2 + 8; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l4 = ord($__astroPHP_M[$t39]);
break 4;
} while (false);
f856(($l2 + 72) & 0xFFFFFFFF, $l1, 45);
$t40 = $l1 + 544; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 548; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
f822($l2, unpack('V', $__astroPHP_M, $t40)[1], $l3, unpack('V', $__astroPHP_M, $t41)[1], ($l2 + 44) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
$t42 = $l2 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$l4 = 8;
break 3;
} while (false);
$t43 = $l1 + 548; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = f861($l6, unpack('V', $__astroPHP_M, $t43)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t44);
} while (false);
$t45 = $l1 + 548; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l6 = unpack('V', $__astroPHP_M, $t45)[1];
do {
$t46 = $l2 + 71; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = ((ord($__astroPHP_M[$t46])) === 0);
if ($t47) { break 1; }
$t48 = f862($l3, $l6);
f306(($l1 + 320) & 0xFFFFFFFF, $t48);
} while (false);
do {
do {
$t49 = $l1 + 544; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l13 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l13 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l4 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l4 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l1 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l1 < 44);
if ($t52) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t53 = $l4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ($l1 < (unpack('V', $__astroPHP_M, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l4 + 16; $t56 = $l1; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
$t57 = f2853($l13, 4, 44);
$l1 = $t57;
$t58 = ($l1 === 0);
if ($t58) { break 3; }
} while (false);
$t59 = $l1 + 40; $t60 = 0; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = $l1 + 36; $t62 = 4294967295; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l1 + 32; $t64 = $l9; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 28; $t66 = $l12; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 24; $t68 = $l10; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 20; $t70 = $l11; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1 + 16; $t72 = $l5; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 12; $t74 = $l8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l1 + 8; $t76 = $l7; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255);
$t77 = $l1 + 4; $t78 = $l6; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l1; $t80 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$l4 = 22;
} while (false);
$t81 = $l0 + 4; $t82 = $l1; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0; $t84 = $l4; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f856($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f863(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$t0 = $l0 + 20; $t1 = 4294967295; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l3 + 20; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l3 + 28; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 16; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f857($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 176) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = f895($l1);
$l3 = $t0;
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l5 = unpack('P', $__astroPHP_M, $t1)[1];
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
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l4 = ((unpack('P', $__astroPHP_M, $t3)[1]) & 0xFFFFFFFF);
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
$t10 = $l2 + 36; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
break 16;
} while (false);
$t11 = $l2 + 156; $t12 = 0; if ($t11 < 0 || $t11 + 2 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255);
$t13 = $l2 + 140; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 132; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 124; $t18 = 4; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 544; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 136; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
f897(($l2 + 40) & 0xFFFFFFFF, $l1, ($l5 & 0xFFFFFFFF), ($l2 + 140) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF);
$t22 = $l2 + 44; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
$l3 = 17;
break 15;
} while (false);
f898(($l2 + 48) & 0xFFFFFFFF, $l1);
$t23 = $l2 + 52; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l2 + 48; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l3 = ord($__astroPHP_M[$t24]);
break 14;
} while (false);
f855(($l2 + 56) & 0xFFFFFFFF, $l1);
$t25 = $l2 + 60; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l2 + 56; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l3 = ord($__astroPHP_M[$t26]);
break 13;
} while (false);
f832(($l2 + 64) & 0xFFFFFFFF, $l1);
$l3 = 9;
$t27 = $l2 + 68; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
break 12;
} while (false);
f869(($l2 + 72) & 0xFFFFFFFF, $l1);
$l3 = 27;
$t28 = $l2 + 76; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
break 11;
} while (false);
f870(($l2 + 80) & 0xFFFFFFFF, $l1);
$l3 = 10;
$t29 = $l2 + 84; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
break 10;
} while (false);
$l3 = 23;
$t30 = f899($l1);
$l1 = $t30;
break 9;
} while (false);
f900(($l2 + 88) & 0xFFFFFFFF, $l1);
$t31 = $l2 + 92; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l2 + 88; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l3 = ord($__astroPHP_M[$t32]);
break 8;
} while (false);
f853(($l2 + 140) & 0xFFFFFFFF, $l1);
do {
do {
$t33 = $l1 + 544; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l4 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l4 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l3 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l1 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l1 < 36);
if ($t36) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t37 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l1 < (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l3 + 16; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
break 2;
} while (false);
$t41 = f2853($l4, 4, 36);
$l1 = $t41;
$t42 = ($l1 === 0);
if ($t42) { break 6; }
} while (false);
__copy($__astroPHP_M, $l1, ($l2 + 140) & 0xFFFFFFFF, 36);
$l3 = 4;
break 7;
} while (false);
f901(($l2 + 104) & 0xFFFFFFFF, $l1, 0);
$l3 = 6;
$t43 = $l2 + 108; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = unpack('V', $__astroPHP_M, $t43)[1];
break 6;
} while (false);
f902(($l2 + 112) & 0xFFFFFFFF, $l1);
$t44 = $l2 + 116; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l2 + 112; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$l3 = ord($__astroPHP_M[$t45]);
break 5;
} while (false);
$t46 = $l1 + 359; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = ((ord($__astroPHP_M[$t46])) === 0);
if ($t47) { break 3; }
f903(($l2 + 96) & 0xFFFFFFFF, $l1);
$l3 = 39;
$t48 = $l2 + 100; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = unpack('V', $__astroPHP_M, $t48)[1];
break 4;
} while (false);
$t49 = f334($l1, 39);
f904(($l2 + 8) & 0xFFFFFFFF, $l1, ($l5 & 0xFFFFFFFF), $t49);
$l3 = 19;
$t50 = $l2 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l1 = unpack('V', $__astroPHP_M, $t50)[1];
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
$t53 = $l2 + 28; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l1 = unpack('V', $__astroPHP_M, $t53)[1];
break 2;
} while (false);
f894(($l2 + 16) & 0xFFFFFFFF, $l1);
$t54 = $l2 + 20; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l1 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l2 + 16; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$l3 = ord($__astroPHP_M[$t55]);
} while (false);
$t56 = $l0; $t57 = $l3; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
$t58 = $l0 + 4; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f858($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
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
$l7 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
do {
do {
do {
do {
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 129);
if ($t4) { break 1; }
f764(($l7 + 32) & 0xFFFFFFFF, $l1);
do {
$t5 = $l7 + 40; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l9 = ord($__astroPHP_M[$t5]);
$t6 = ($l9 === 108);
if ($t6) { break 1; }
$t7 = (($l9 & 254) === 162);
if ($t7) { break 1; }
$t8 = ($l9 === 166);
if ($t8) { break 1; }
$t9 = (((($l9 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t9) { break 1; }
$t10 = (((($l9 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t10) { break 3; }
} while (false);
f337($l1);
$l9 = 1;
$t11 = $l5; $t12 = 1; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l14 = unpack('P', $__astroPHP_M, $t13)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$t14 = (($l10 & 255) === 166);
if ($t14) { break 11; }
$t15 = (((($l10 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t15) { break 11; }
$t16 = (((($l10 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t16) { break 3; }
break 11;
} while (false);
$l9 = 0;
$t17 = f334($l1, 101);
$t18 = $t17;
if ($t18) { break 10; }
} while (false);
$t19 = $l1 + 296; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l14 = unpack('P', $__astroPHP_M, $t19)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$l9 = 0;
$t20 = $l1 + 553; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (ord($__astroPHP_M[$t20])) & 16;
if ($t21) { break 2; }
} while (false);
$t22 = (($l10 & 255) === 108);
if ($t22) { break 5; }
} while (false);
do {
do {
do {
do {
$t23 = (($l10 & 254) === 162);
if ($t23) { break 1; }
$t24 = $l9;
if ($t24) { break 5; }
$t25 = $l1 + 552; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = (((ord($__astroPHP_M[$t25])) & 1) === 0);
if ($t26) { break 5; }
do {
$t27 = (($l14 & 256) !== 0);
if ($t27) { break 1; }
$t28 = f334($l1, 96);
$t29 = $t28;
if ($t29) { break 3; }
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l10 = ord($__astroPHP_M[$t30]);
} while (false);
do {
$l9 = $l10 & 255;
$t31 = ($l9 === 107);
if ($t31) { break 1; }
$t32 = ($l9 !== 135);
if ($t32) { break 6; }
} while (false);
$t33 = f373($l1);
$l11 = $t33;
$t34 = ($l11 === 0);
if ($t34) { break 5; }
$t35 = $l1 + 548; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l12 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 544; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l13 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l13 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l10 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l10 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l9 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l9 < 24);
if ($t39) { break 3; }
$l9 = (($l9 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t40 = $l10; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l9 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 3; }
$t42 = $l10 + 16; $t43 = $l9; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 4;
} while (false);
$l9 = 0;
$t44 = (($l3 & 255) === 38);
if ($t44) { break 5; }
$l10 = $l4;
break 6;
} while (false);
$t45 = $l1 + 548; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l11 = unpack('V', $__astroPHP_M, $t45)[1];
do {
do {
$t46 = $l1 + 544; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l12 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l12 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l10 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l10 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l9 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l9 < 20);
if ($t49) { break 1; }
$l9 = (($l9 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t50 = $l10; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l9 < (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
$t52 = $l10 + 16; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 2;
} while (false);
$t54 = f2853($l12, 4, 20);
$l9 = $t54;
$t55 = ($l9 === 0);
if ($t55) { break 8; }
} while (false);
$t56 = $l9 + 16; $t57 = 4294967295; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l9 + 12; $t59 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l9 + 8; $t61 = $l3; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = $l9 + 4; $t63 = $l11; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l9; $t65 = $l2; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l3 = 37;
$l4 = $l9;
continue 10;
} while (false);
$t66 = f2853($l13, 4, 24);
$l9 = $t66;
$t67 = ($l9 === 0);
if ($t67) { break 6; }
} while (false);
$t68 = $l9 + 20; $t69 = 4294967295; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l9 + 16; $t71 = $l11; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l9 + 12; $t73 = $l4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l9 + 8; $t75 = $l3; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l9 + 4; $t77 = $l12; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l9; $t79 = $l2; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$l3 = 38;
$l4 = $l9;
continue 8;
} while (false);
$t80 = $l0 + 4; $t81 = $l4; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0; $t83 = $l3; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$__astroPHP_G0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t84 = $l4 + 16; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l9 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l4 + 12; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l10 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l4 + 8; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$l3 = ord($__astroPHP_M[$t86]);
} while (false);
$t87 = $l5; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
f866(($l7 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l10, ord($__astroPHP_M[$t87]), $l9);
$l3 = 26;
$t88 = $l7 + 28; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l4 = unpack('V', $__astroPHP_M, $t88)[1];
continue 5;
} while (false);
$t89 = (($l3 & 255) !== 38);
if ($t89) { break 2; }
$t90 = $l1 + 548; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = f932($l2, unpack('V', $__astroPHP_M, $t90)[1]);
f306($l8, $t91);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f933(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l9);
$t92 = $l7 + 20; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l4 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = $l7 + 16; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$l3 = ord($__astroPHP_M[$t93]);
continue 2;
} while (false);
do {
$t94 = (($l3 & 255) !== 38);
if ($t94) { break 1; }
$t95 = $l1 + 548; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = f932($l2, unpack('V', $__astroPHP_M, $t95)[1]);
f306($l8, $t96);
} while (false);
f934(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l9);
$t97 = $l7 + 12; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l4 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = $l7 + 8; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$l3 = ord($__astroPHP_M[$t98]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f859($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1074198, 43);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f860($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1068572, 50);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f861($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070512, 34);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1070546, 26);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f862($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070572, 64);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f863($l0, $l1, $l2) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l6 = unpack('P', $__astroPHP_M, $t0)[1];
f775(($l3 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
f297($l1, $l2);
$t3 = f413($l5, $l4);
$t4 = $l0 + 16; $t5 = $t3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 12; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 8; $t9 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l6; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f864($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (((((ord($__astroPHP_M[$t0])) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t1) { break 1; }
f253($l0, $l1);
break 2;
} while (false);
f863(($l2 + 12) & 0xFFFFFFFF, $l1, 4);
$t2 = $l0 + 20; $t3 = 4294967295; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l0; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l2 + 20; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l2 + 28; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 16; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f865($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l2 = 1;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) + 4294967207) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
f265($l0, $l1);
return;
} while (false);
$l2 = 0;
} while (false);
f337($l1);
$t3 = $l0 + 12; $t4 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
$t5 = $l0 + 8; $t6 = 4294967295; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 548; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 4; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

