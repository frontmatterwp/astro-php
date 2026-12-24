<?php
namespace AstroPHP\Internal\Generated;
function f22($l0, $l1) {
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
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } else { break 1; }
} while (false);
$t3 = $l0; $t4 = 0; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
break 6;
} while (false);
$t5 = $l0; $t6 = 1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$t7 = $l1 + 1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 1; $t9 = ord($__astroPHP_M[$t7]); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
break 5;
} while (false);
f110($l0, ($l1 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f24($l0, unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1]);
break 3;
} while (false);
f18($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
f227(($l2 + 40) & 0xFFFFFFFF, 1, unpack('V', $__astroPHP_M, $t12)[1]);
do {
$t13 = $l2 + 40; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) !== 4294967294);
if ($t14) { break 1; }
$t15 = $l2 + 44; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 4; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = 255; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
break 2;
} while (false);
$t20 = $l2 + 56; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 32; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l2 + 48; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 24; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l2 + 40; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l2 + 16; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l1 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l1 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l2 + 72; $t33 = ($l1) ? (unpack('V', $__astroPHP_M, $t30)[1]) : 0; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 68; $t35 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 64; $t37 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 60; $t39 = 0; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l4 = (int)(($l1 !== 0));
$t40 = $l2 + 56; $t41 = $l4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 52; $t43 = $l3; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l2 + 48; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 44; $t47 = 0; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 40; $t49 = $l4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f155(($l2 + 8) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF);
$t50 = $l2 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l1 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = ($l1 === 0);
if ($t51) { break 2; }
$t52 = $l2 + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = f111(($l2 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroPHP_M, $t52)[1]);
$l1 = $t53;
$t54 = ($l1 === 0);
if ($t54) { continue 1; }
break;
}
$t55 = $l0; $t56 = 255; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255);
$t57 = $l0 + 4; $t58 = $l1; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
f183(($l2 + 28) & 0xFFFFFFFF);
f28(($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t59 = $l2 + 32; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l2 + 56; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l2 + 24; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l2 + 48; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l2 + 16; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l2 + 40; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
f221($l0, ($l2 + 40) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f23($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f24($l0, unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1]);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f24($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f108(($l3 + 20) & 0xFFFFFFFF, $l1, $l2);
$t0 = $l3 + 28; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l3 + 16; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3 + 20; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l3 + 8; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l0; $t7 = 3; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l3 + 5; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 1; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f25($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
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
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f26($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f1451($l0);
f1546($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f27($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f185($l0);
f186($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f28($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f26($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f29($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f30($l0, $l1) {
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
f31($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
f32($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === 255);
if ($t3) { break 1; }
f33($l0, ($l1 + 56) & 0xFFFFFFFF);
} while (false);
do {
$t4 = $l1 + 64; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l3 === 0);
if ($t5) { break 1; }
f34($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = __mul32((unpack('V', $__astroPHP_M, $t6)[1]), 24);
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
f35(($l3 + 8) & 0xFFFFFFFF);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l5 === 0);
if ($t10) { break 2; }
f34($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t11 = $l1 + 84; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f2604($l2, ((unpack('V', $__astroPHP_M, $t11)[1]) + 8) & 0xFFFFFFFF);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = ((unpack('V', $__astroPHP_M, $t12)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
do {
do {
do {
$t16 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ord($__astroPHP_M[$t16]);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 4; } elseif ($t17 === 4) { break 5; } else { break 1; }
} while (false);
f36($l0, ($l4 + 8) & 0xFFFFFFFF);
break 6;
} while (false);
f31($l0, ($l4 + 8) & 0xFFFFFFFF);
f37($l0, ($l4 + 24) & 0xFFFFFFFF);
$t18 = $l4 + 32; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
f38($l0, unpack('V', $__astroPHP_M, $t18)[1], $l3);
break 5;
} while (false);
f31($l0, ($l4 + 8) & 0xFFFFFFFF);
f37($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t19 = $l4 + 32; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 1; }
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t21 = $l4 + 36; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t21])) === 255);
if ($t22) { break 4; }
f33($l0, ($l4 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
f31($l0, ($l4 + 8) & 0xFFFFFFFF);
f37($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t23 = $l4 + 32; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l1 === 0);
if ($t24) { break 1; }
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t25 = $l4 + 36; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) === 255);
if ($t26) { break 3; }
f33($l0, ($l4 + 36) & 0xFFFFFFFF);
break 3;
} while (false);
f40($l0, $l4);
break 2;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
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
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f31($l0, $l1) {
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
$l1 = __mul32((unpack('V', $__astroPHP_M, $t0)[1]), 20);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l1 === 0);
if ($t2) { break 2; }
f33($l0, ($l3 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 4294967276) & 0xFFFFFFFF;
$l3 = ($l3 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f32($l0, $l1) {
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
$l1 = __mul32((unpack('V', $__astroPHP_M, $t0)[1]), 60);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l1 === 0);
if ($t2) { break 2; }
f43($l0, $l3);
$l1 = ($l1 + 4294967236) & 0xFFFFFFFF;
$l3 = ($l3 + 60) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f33($l0, $l1) {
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
do {
do {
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
if ($t1 === 0) { break 33; } elseif ($t1 === 1) { break 33; } elseif ($t1 === 2) { break 33; } elseif ($t1 === 3) { break 33; } elseif ($t1 === 4) { break 33; } elseif ($t1 === 5) { break 33; } elseif ($t1 === 6) { break 29; } elseif ($t1 === 7) { break 33; } elseif ($t1 === 8) { break 33; } elseif ($t1 === 9) { break 33; } elseif ($t1 === 10) { break 1; } elseif ($t1 === 11) { break 2; } elseif ($t1 === 12) { break 3; } elseif ($t1 === 13) { break 4; } elseif ($t1 === 14) { break 5; } elseif ($t1 === 15) { break 6; } elseif ($t1 === 16) { break 7; } elseif ($t1 === 17) { break 8; } elseif ($t1 === 18) { break 9; } elseif ($t1 === 19) { break 10; } elseif ($t1 === 20) { break 11; } elseif ($t1 === 21) { break 12; } elseif ($t1 === 22) { break 13; } elseif ($t1 === 23) { break 14; } elseif ($t1 === 24) { break 15; } elseif ($t1 === 25) { break 16; } elseif ($t1 === 26) { break 17; } elseif ($t1 === 27) { break 33; } elseif ($t1 === 28) { break 18; } elseif ($t1 === 29) { break 19; } elseif ($t1 === 30) { break 20; } elseif ($t1 === 31) { break 21; } elseif ($t1 === 32) { break 22; } elseif ($t1 === 33) { break 23; } elseif ($t1 === 34) { break 24; } elseif ($t1 === 35) { break 25; } elseif ($t1 === 36) { break 26; } elseif ($t1 === 37) { break 27; } elseif ($t1 === 38) { break 30; } elseif ($t1 === 39) { break 31; } elseif ($t1 === 40) { break 34; } elseif ($t1 === 41) { break 34; } elseif ($t1 === 42) { break 34; } elseif ($t1 === 43) { break 34; } elseif ($t1 === 44) { break 34; } elseif ($t1 === 45) { break 34; } elseif ($t1 === 46) { break 34; } elseif ($t1 === 47) { break 34; } elseif ($t1 === 48) { break 32; } elseif ($t1 === 49) { break 32; } elseif ($t1 === 50) { break 32; } else { break 33; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f2604(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = ((unpack('V', $__astroPHP_M, $t3)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t5 = ($l3 === 0);
if ($t5) { break 33; }
do {
do {
do {
do {
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l4 = ord($__astroPHP_M[$t6]);
$t7 = $l4;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 1; } elseif ($t7 === 2) { break 1; } elseif ($t7 === 3) { break 1; } elseif ($t7 === 4) { break 1; } elseif ($t7 === 5) { break 1; } elseif ($t7 === 6) { break 1; } elseif ($t7 === 7) { break 1; } elseif ($t7 === 8) { break 1; } elseif ($t7 === 9) { break 1; } elseif ($t7 === 10) { break 1; } elseif ($t7 === 11) { break 1; } elseif ($t7 === 12) { break 1; } elseif ($t7 === 13) { break 1; } elseif ($t7 === 14) { break 1; } elseif ($t7 === 15) { break 1; } elseif ($t7 === 16) { break 1; } elseif ($t7 === 17) { break 1; } elseif ($t7 === 18) { break 1; } elseif ($t7 === 19) { break 1; } elseif ($t7 === 20) { break 1; } elseif ($t7 === 21) { break 1; } elseif ($t7 === 22) { break 1; } elseif ($t7 === 23) { break 1; } elseif ($t7 === 24) { break 1; } elseif ($t7 === 25) { break 1; } elseif ($t7 === 26) { break 1; } elseif ($t7 === 27) { break 1; } elseif ($t7 === 28) { break 1; } elseif ($t7 === 29) { break 1; } elseif ($t7 === 30) { break 1; } elseif ($t7 === 31) { break 1; } elseif ($t7 === 32) { break 1; } elseif ($t7 === 33) { break 1; } elseif ($t7 === 34) { break 1; } elseif ($t7 === 35) { break 1; } elseif ($t7 === 36) { break 1; } elseif ($t7 === 37) { break 1; } elseif ($t7 === 38) { break 1; } elseif ($t7 === 39) { break 1; } elseif ($t7 === 40) { break 38; } elseif ($t7 === 41) { break 38; } elseif ($t7 === 42) { break 38; } elseif ($t7 === 43) { break 38; } elseif ($t7 === 44) { break 38; } elseif ($t7 === 45) { break 38; } elseif ($t7 === 46) { break 38; } elseif ($t7 === 47) { break 38; } elseif ($t7 === 48) { break 1; } elseif ($t7 === 49) { break 1; } elseif ($t7 === 50) { break 1; } elseif ($t7 === 51) { break 38; } elseif ($t7 === 52) { break 38; } elseif ($t7 === 53) { break 38; } elseif ($t7 === 54) { break 38; } elseif ($t7 === 55) { break 38; } elseif ($t7 === 56) { break 38; } elseif ($t7 === 57) { break 38; } elseif ($t7 === 58) { break 38; } elseif ($t7 === 59) { break 38; } elseif ($t7 === 60) { break 38; } elseif ($t7 === 61) { break 38; } elseif ($t7 === 62) { break 38; } elseif ($t7 === 63) { break 38; } elseif ($t7 === 64) { break 2; } elseif ($t7 === 65) { break 4; } else { break 1; }
} while (false);
$l5 = $l1;
do {
$t8 = $l4;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 3; } elseif ($t8 === 3) { break 3; } elseif ($t8 === 4) { break 3; } elseif ($t8 === 5) { break 3; } elseif ($t8 === 6) { break 3; } elseif ($t8 === 7) { break 3; } elseif ($t8 === 8) { break 3; } elseif ($t8 === 9) { break 3; } elseif ($t8 === 10) { break 3; } elseif ($t8 === 11) { break 3; } elseif ($t8 === 12) { break 3; } elseif ($t8 === 13) { break 3; } elseif ($t8 === 14) { break 3; } elseif ($t8 === 15) { break 3; } elseif ($t8 === 16) { break 3; } elseif ($t8 === 17) { break 3; } elseif ($t8 === 18) { break 3; } elseif ($t8 === 19) { break 3; } elseif ($t8 === 20) { break 3; } elseif ($t8 === 21) { break 3; } elseif ($t8 === 22) { break 3; } elseif ($t8 === 23) { break 3; } elseif ($t8 === 24) { break 3; } elseif ($t8 === 25) { break 3; } elseif ($t8 === 26) { break 3; } elseif ($t8 === 27) { break 3; } elseif ($t8 === 28) { break 3; } elseif ($t8 === 29) { break 3; } elseif ($t8 === 30) { break 3; } elseif ($t8 === 31) { break 3; } elseif ($t8 === 32) { break 3; } elseif ($t8 === 33) { break 3; } elseif ($t8 === 34) { break 3; } elseif ($t8 === 35) { break 3; } elseif ($t8 === 36) { break 3; } elseif ($t8 === 37) { break 3; } elseif ($t8 === 38) { break 3; } elseif ($t8 === 39) { break 3; } elseif ($t8 === 40) { break 1; } elseif ($t8 === 41) { break 1; } elseif ($t8 === 42) { break 1; } elseif ($t8 === 43) { break 1; } elseif ($t8 === 44) { break 1; } elseif ($t8 === 45) { break 1; } elseif ($t8 === 46) { break 1; } elseif ($t8 === 47) { break 1; } elseif ($t8 === 48) { break 3; } elseif ($t8 === 49) { break 3; } elseif ($t8 === 50) { break 3; } else { break 1; }
} while (false);
f2988(1061500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = (($l1 + 4) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = ((unpack('V', $__astroPHP_M, $t9)[1]) + 8) & 0xFFFFFFFF;
} while (false);
f33($l0, $l5);
} while (false);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = f2552($l1);
do {
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l3 === 0);
if ($t13) { break 1; }
f32($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
f41($l0, unpack('V', $__astroPHP_M, $t14)[1]);
do {
$t15 = $l1 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l3 === 0);
if ($t16) { break 1; }
f39($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
f48($l0, unpack('V', $__astroPHP_M, $t17)[1]);
break 31;
} while (false);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
f61($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 25;
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = ((unpack('V', $__astroPHP_M, $t19)[1]) + 8) & 0xFFFFFFFF;
continue 24;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 23;
} while (false);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
f62($l0, unpack('V', $__astroPHP_M, $t21)[1]);
break 27;
} while (false);
do {
do {
do {
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ord($__astroPHP_M[$t23]);
if ($t24 === 0) { break 1; } elseif ($t24 === 1) { break 2; } else { break 3; }
} while (false);
$t25 = $l1 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
f62($l0, unpack('V', $__astroPHP_M, $t25)[1]);
break 28;
} while (false);
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = ((unpack('V', $__astroPHP_M, $t26)[1]) + 8) & 0xFFFFFFFF;
continue 22;
} while (false);
f63($l0, ($l1 + 8) & 0xFFFFFFFF);
break 26;
} while (false);
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
f30($l0, unpack('V', $__astroPHP_M, $t27)[1]);
break 25;
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
f33($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 19;
} while (false);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
f38($l0, unpack('V', $__astroPHP_M, $t29)[1], $l1);
break 23;
} while (false);
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
f33($l0, ($l3 + 8) & 0xFFFFFFFF);
$l1 = ($l3 + 16) & 0xFFFFFFFF;
$t31 = $l3 + 16; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ((ord($__astroPHP_M[$t31])) !== 255);
if ($t32) { continue 17; }
break 22;
} while (false);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l1 = unpack('V', $__astroPHP_M, $t33)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 16;
} while (false);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t35 = $l1 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l3 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l3 === 0);
if ($t36) { break 1; }
f34($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
f49($l0, ($l1 + 20) & 0xFFFFFFFF);
break 20;
} while (false);
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
f64($l0, ((unpack('V', $__astroPHP_M, $t37)[1]) + 8) & 0xFFFFFFFF);
break 19;
} while (false);
$t38 = $l1 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l1 = ((unpack('V', $__astroPHP_M, $t38)[1]) + 8) & 0xFFFFFFFF;
continue 13;
} while (false);
$t39 = $l1 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
f65($l0, ((unpack('V', $__astroPHP_M, $t39)[1]) + 8) & 0xFFFFFFFF);
break 17;
} while (false);
$t40 = $l1 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t41 = $l1 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l3 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l3 === 0);
if ($t42) { break 1; }
f34($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
f66($l0, ($l1 + 20) & 0xFFFFFFFF);
break 16;
} while (false);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = ((unpack('V', $__astroPHP_M, $t43)[1]) + 8) & 0xFFFFFFFF;
continue 10;
} while (false);
$t44 = $l1 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
f67($l0, ((unpack('V', $__astroPHP_M, $t44)[1]) + 8) & 0xFFFFFFFF);
break 14;
} while (false);
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l3 = unpack('V', $__astroPHP_M, $t45)[1];
$l1 = ($l3 + 8) & 0xFFFFFFFF;
$t46 = $l3 + 8; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = ((ord($__astroPHP_M[$t46])) !== 255);
if ($t47) { continue 8; }
break 13;
} while (false);
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = ((unpack('V', $__astroPHP_M, $t48)[1]) + 32) & 0xFFFFFFFF;
continue 7;
} while (false);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
f51($l0, unpack('V', $__astroPHP_M, $t49)[1]);
break 11;
} while (false);
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
f52($l0, ((unpack('V', $__astroPHP_M, $t50)[1]) + 20) & 0xFFFFFFFF);
break 10;
} while (false);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
f68($l0, unpack('V', $__astroPHP_M, $t51)[1]);
break 9;
} while (false);
$t52 = $l1 + 4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
f68($l0, unpack('V', $__astroPHP_M, $t52)[1]);
break 8;
} while (false);
$t53 = $l1 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
f69($l0, unpack('V', $__astroPHP_M, $t53)[1]);
break 7;
} while (false);
$t54 = $l1 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l1 = ((unpack('V', $__astroPHP_M, $t54)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = $l1 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
f66($l0, unpack('V', $__astroPHP_M, $t55)[1]);
break 4;
} while (false);
$t56 = $l1 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l1 = unpack('V', $__astroPHP_M, $t56)[1];
f33($l0, ($l1 + 8) & 0xFFFFFFFF);
$t57 = $l1 + 16; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
f34($l0, ((unpack('V', $__astroPHP_M, $t57)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t58 = $l1 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
f49($l0, ((unpack('V', $__astroPHP_M, $t58)[1]) + 32) & 0xFFFFFFFF);
break 2;
} while (false);
f63($l0, $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f34($l0, $l1) {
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
f39($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f35($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 2; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f36($l0, $l1) {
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
f55($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f37($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = (($l2 & 126) === 64);
if ($t1) { break 1; }
do {
do {
$t2 = $l2;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 2; } elseif ($t2 === 4) { break 2; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 2; } elseif ($t2 === 8) { break 2; } elseif ($t2 === 9) { break 2; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 2; } elseif ($t2 === 12) { break 2; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 2; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 2; } elseif ($t2 === 17) { break 2; } elseif ($t2 === 18) { break 2; } elseif ($t2 === 19) { break 2; } elseif ($t2 === 20) { break 2; } elseif ($t2 === 21) { break 2; } elseif ($t2 === 22) { break 2; } elseif ($t2 === 23) { break 2; } elseif ($t2 === 24) { break 2; } elseif ($t2 === 25) { break 2; } elseif ($t2 === 26) { break 2; } elseif ($t2 === 27) { break 2; } elseif ($t2 === 28) { break 2; } elseif ($t2 === 29) { break 2; } elseif ($t2 === 30) { break 2; } elseif ($t2 === 31) { break 2; } elseif ($t2 === 32) { break 2; } elseif ($t2 === 33) { break 2; } elseif ($t2 === 34) { break 2; } elseif ($t2 === 35) { break 2; } elseif ($t2 === 36) { break 2; } elseif ($t2 === 37) { break 2; } elseif ($t2 === 38) { break 2; } elseif ($t2 === 39) { break 2; } elseif ($t2 === 40) { break 1; } elseif ($t2 === 41) { break 1; } elseif ($t2 === 42) { break 1; } elseif ($t2 === 43) { break 1; } elseif ($t2 === 44) { break 1; } elseif ($t2 === 45) { break 1; } elseif ($t2 === 46) { break 1; } elseif ($t2 === 47) { break 1; } elseif ($t2 === 48) { break 2; } elseif ($t2 === 49) { break 2; } elseif ($t2 === 50) { break 2; } else { break 1; }
} while (false);
f2988(1061532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f33($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f38($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$t0 = f2565($l1);
do {
$t1 = $l1 + 36; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f32($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t3 = $l1 + 40; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
f42($l0, $l3);
} while (false);
$t5 = $l1 + 44; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f41($l0, unpack('V', $__astroPHP_M, $t5)[1]);
do {
$t6 = $l1 + 48; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l3 === 0);
if ($t7) { break 1; }
f39($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t8 = $l1 + 52; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 1; }
f48($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f39($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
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
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 25; } elseif ($t1 === 1) { break 25; } elseif ($t1 === 2) { break 25; } elseif ($t1 === 3) { break 25; } elseif ($t1 === 4) { break 25; } elseif ($t1 === 5) { break 25; } elseif ($t1 === 6) { break 25; } elseif ($t1 === 7) { break 25; } elseif ($t1 === 8) { break 25; } elseif ($t1 === 9) { break 25; } elseif ($t1 === 10) { break 25; } elseif ($t1 === 11) { break 25; } elseif ($t1 === 12) { break 25; } elseif ($t1 === 13) { break 25; } elseif ($t1 === 14) { break 2; } elseif ($t1 === 15) { break 3; } elseif ($t1 === 16) { break 4; } elseif ($t1 === 17) { break 5; } elseif ($t1 === 18) { break 24; } elseif ($t1 === 19) { break 6; } elseif ($t1 === 20) { break 7; } elseif ($t1 === 21) { break 8; } elseif ($t1 === 22) { break 9; } elseif ($t1 === 23) { break 10; } elseif ($t1 === 24) { break 11; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 12; } elseif ($t1 === 27) { break 13; } elseif ($t1 === 28) { break 14; } elseif ($t1 === 29) { break 15; } elseif ($t1 === 30) { break 16; } elseif ($t1 === 31) { break 17; } elseif ($t1 === 32) { break 18; } elseif ($t1 === 33) { break 19; } elseif ($t1 === 34) { break 20; } elseif ($t1 === 35) { break 21; } elseif ($t1 === 36) { break 22; } elseif ($t1 === 37) { break 25; } else { break 25; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF;
continue 21;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
f39($l0, ($l1 + 16) & 0xFFFFFFFF);
f39($l0, ($l1 + 24) & 0xFFFFFFFF);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 20;
} while (false);
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l3 === 0);
if ($t6) { break 1; }
f32($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f41($l0, unpack('V', $__astroPHP_M, $t7)[1]);
$t8 = $l1 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = ((unpack('V', $__astroPHP_M, $t8)[1]) + 8) & 0xFFFFFFFF;
continue 19;
} while (false);
do {
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l3 === 0);
if ($t11) { break 1; }
f32($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l3 === 0);
if ($t13) { break 1; }
f42($l0, $l3);
} while (false);
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
f41($l0, unpack('V', $__astroPHP_M, $t14)[1]);
$t15 = $l1 + 20; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = ((unpack('V', $__astroPHP_M, $t15)[1]) + 8) & 0xFFFFFFFF;
continue 18;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 17;
} while (false);
$t17 = $l1 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (unpack('V', $__astroPHP_M, $t17)[1]) + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
f43($l0, unpack('V', $__astroPHP_M, $t18)[1]);
break 18;
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
f34($l0, ((unpack('V', $__astroPHP_M, $t19)[1]) + 8) & 0xFFFFFFFF);
break 17;
} while (false);
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
f44($l0, ((unpack('V', $__astroPHP_M, $t20)[1]) + 8) & 0xFFFFFFFF);
break 16;
} while (false);
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
f39($l0, ($l3 + 36) & 0xFFFFFFFF);
do {
$t22 = $l3 + 44; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) === 255);
if ($t23) { break 1; }
f39($l0, ($l3 + 44) & 0xFFFFFFFF);
} while (false);
$l1 = ($l3 + 52) & 0xFFFFFFFF;
$t24 = $l3 + 52; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) !== 255);
if ($t25) { continue 13; }
break 15;
} while (false);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
f45($l0, ((unpack('V', $__astroPHP_M, $t26)[1]) + 32) & 0xFFFFFFFF);
break 14;
} while (false);
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
f2604($l2, ($l1 + 8) & 0xFFFFFFFF);
f34($l0, ($l1 + 24) & 0xFFFFFFFF);
break 13;
} while (false);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
f2604(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t28)[1]) + 8) & 0xFFFFFFFF);
$t29 = $l2 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = ((unpack('V', $__astroPHP_M, $t29)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t30 = $l2 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t31 = ($l1 === 0);
if ($t31) { break 13; }
f45($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l1 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
f46($l0, ((unpack('V', $__astroPHP_M, $t32)[1]) + 8) & 0xFFFFFFFF);
break 11;
} while (false);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l1 = ((unpack('V', $__astroPHP_M, $t33)[1]) + 8) & 0xFFFFFFFF;
continue 8;
} while (false);
$t34 = $l1 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (unpack('V', $__astroPHP_M, $t34)[1]) + 24; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l1 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l1 === 0);
if ($t36) { break 9; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 7;
} while (false);
do {
do {
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 8; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = ((ord($__astroPHP_M[$t38])) !== 3);
if ($t39) { break 1; }
$t40 = $l1 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
f47($l0, unpack('V', $__astroPHP_M, $t40)[1]);
break 2;
} while (false);
f35(($l1 + 8) & 0xFFFFFFFF);
} while (false);
$t41 = $l1 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l1 === 0);
if ($t42) { break 8; }
f34($l0, ($l1 + 8) & 0xFFFFFFFF);
break 8;
} while (false);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = unpack('V', $__astroPHP_M, $t43)[1];
f35(($l1 + 8) & 0xFFFFFFFF);
$t44 = $l1 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = ($l1 === 0);
if ($t45) { break 7; }
f34($l0, ($l1 + 8) & 0xFFFFFFFF);
break 7;
} while (false);
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
f34($l0, ((unpack('V', $__astroPHP_M, $t46)[1]) + 8) & 0xFFFFFFFF);
break 6;
} while (false);
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l1 = ((unpack('V', $__astroPHP_M, $t47)[1]) + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = ((unpack('V', $__astroPHP_M, $t48)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = ((unpack('V', $__astroPHP_M, $t49)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
f47($l0, unpack('V', $__astroPHP_M, $t50)[1]);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f40($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroPHP_M, $t0)[1]), 24);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$t3 = $l4 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f39($l0, ((unpack('V', $__astroPHP_M, $t3)[1]) + 8) & 0xFFFFFFFF);
$l3 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l1 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f39($l0, ((unpack('V', $__astroPHP_M, $t4)[1]) + 8) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f41($l0, $l1) {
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
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = __mul32((unpack('V', $__astroPHP_M, $t0)[1]), 48);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f31($l0, ($l4 + 8) & 0xFFFFFFFF);
f58($l0, ($l4 + 24) & 0xFFFFFFFF);
do {
$t3 = $l4 + 32; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 1; }
f39($l0, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = $l4 + 36; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 2; }
f33($l0, $l5);
break 2;
} while (false);
do {
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l4 === 0);
if ($t8) { break 1; }
f31($l0, ($l4 + 8) & 0xFFFFFFFF);
f58($l0, ($l4 + 32) & 0xFFFFFFFF);
$t9 = $l4 + 44; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l4 === 0);
if ($t10) { break 1; }
f39($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l4 = ($l4 + 48) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f42($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
f39($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f43($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l1 + 36; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 255);
if ($t1) { break 1; }
f39($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === 255);
if ($t3) { break 1; }
f39($l0, ($l1 + 44) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f44($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 2; } else { break 3; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f66($l0, unpack('V', $__astroPHP_M, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f33($l0, ((unpack('V', $__astroPHP_M, $t3)[1]) + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f45($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 3; } elseif ($t1 === 6) { break 3; } elseif ($t1 === 7) { break 3; } elseif ($t1 === 8) { break 3; } elseif ($t1 === 9) { break 3; } elseif ($t1 === 10) { break 3; } elseif ($t1 === 11) { break 3; } elseif ($t1 === 12) { break 3; } elseif ($t1 === 13) { break 3; } elseif ($t1 === 14) { break 3; } elseif ($t1 === 15) { break 3; } elseif ($t1 === 16) { break 3; } elseif ($t1 === 17) { break 3; } elseif ($t1 === 18) { break 3; } elseif ($t1 === 19) { break 3; } elseif ($t1 === 20) { break 3; } elseif ($t1 === 21) { break 3; } elseif ($t1 === 22) { break 3; } elseif ($t1 === 23) { break 3; } elseif ($t1 === 24) { break 3; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 3; } elseif ($t1 === 27) { break 3; } elseif ($t1 === 28) { break 3; } elseif ($t1 === 29) { break 3; } elseif ($t1 === 30) { break 3; } elseif ($t1 === 31) { break 3; } elseif ($t1 === 32) { break 3; } elseif ($t1 === 33) { break 3; } elseif ($t1 === 34) { break 3; } elseif ($t1 === 35) { break 3; } elseif ($t1 === 36) { break 3; } elseif ($t1 === 37) { break 3; } elseif ($t1 === 38) { break 1; } elseif ($t1 === 39) { break 1; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 1; } elseif ($t1 === 49) { break 1; } elseif ($t1 === 50) { break 1; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 4; } elseif ($t1 === 65) { break 2; } else { break 3; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 8) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t3 = $l2;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 3; } elseif ($t3 === 4) { break 3; } elseif ($t3 === 5) { break 3; } elseif ($t3 === 6) { break 3; } elseif ($t3 === 7) { break 3; } elseif ($t3 === 8) { break 3; } elseif ($t3 === 9) { break 3; } elseif ($t3 === 10) { break 3; } elseif ($t3 === 11) { break 3; } elseif ($t3 === 12) { break 3; } elseif ($t3 === 13) { break 3; } elseif ($t3 === 14) { break 3; } elseif ($t3 === 15) { break 3; } elseif ($t3 === 16) { break 3; } elseif ($t3 === 17) { break 3; } elseif ($t3 === 18) { break 3; } elseif ($t3 === 19) { break 3; } elseif ($t3 === 20) { break 3; } elseif ($t3 === 21) { break 3; } elseif ($t3 === 22) { break 3; } elseif ($t3 === 23) { break 3; } elseif ($t3 === 24) { break 3; } elseif ($t3 === 25) { break 1; } elseif ($t3 === 26) { break 3; } elseif ($t3 === 27) { break 3; } elseif ($t3 === 28) { break 3; } elseif ($t3 === 29) { break 3; } elseif ($t3 === 30) { break 3; } elseif ($t3 === 31) { break 3; } elseif ($t3 === 32) { break 3; } elseif ($t3 === 33) { break 3; } elseif ($t3 === 34) { break 3; } elseif ($t3 === 35) { break 3; } elseif ($t3 === 36) { break 3; } elseif ($t3 === 37) { break 3; } else { break 1; }
} while (false);
f2988(1061516);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = ((unpack('V', $__astroPHP_M, $t4)[1]) + 8) & 0xFFFFFFFF;
} while (false);
f39($l0, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f46($l0, $l1) {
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
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
f40($l0, $l4);
break 6;
} while (false);
f37($l0, ($l4 + 8) & 0xFFFFFFFF);
$t6 = $l4 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l4 === 0);
if ($t7) { break 5; }
f39($l0, ($l4 + 8) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l5 === 0);
if ($t9) { break 1; }
f32($l0, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l4 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l5 === 0);
if ($t11) { break 1; }
f42($l0, $l5);
} while (false);
$t12 = $l4 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
f41($l0, unpack('V', $__astroPHP_M, $t12)[1]);
$t13 = $l4 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l4 === 0);
if ($t14) { break 4; }
f39($l0, ($l4 + 8) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t15 = $l4 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l5 === 0);
if ($t16) { break 1; }
f32($l0, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
f41($l0, unpack('V', $__astroPHP_M, $t17)[1]);
$t18 = $l4 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l4 === 0);
if ($t19) { break 3; }
f39($l0, ($l4 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
f72($l0, $l4);
break 2;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f47($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1 + 40; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
f64($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t2 = $l1 + 44; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l2 = ord($__astroPHP_M[$t2]);
$t3 = ($l2 === 2);
if ($t3) { break 1; }
$l3 = ($l1 + 44) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t4 = (($l2 & 1) === 0);
if ($t4) { break 2; }
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l2 = ord($__astroPHP_M[$t6]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t7 = $l1 + 52; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l2 === 0);
if ($t8) { break 1; }
f34($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f48($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
f36($l0, ($l1 + 24) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f49($l0, $l1) {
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
$l3 = ((unpack('V', $__astroPHP_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$l4 = $l1;
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 64);
if ($t4) { break 1; }
$t5 = (($l1 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = ((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
f33($l0, $l4);
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f50($l0, $l1) {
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
if ($t1 === 0) { break 6; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 6; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f51($l0, unpack('V', $__astroPHP_M, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f52($l0, ((unpack('V', $__astroPHP_M, $t3)[1]) + 20) & 0xFFFFFFFF);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f53($l0, ((unpack('V', $__astroPHP_M, $t4)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f33($l0, ((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f54($l0, ((unpack('V', $__astroPHP_M, $t6)[1]) + 8) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f51($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f71(($l3 + 8) & 0xFFFFFFFF);
do {
$t1 = $l3 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l4 === 0);
if ($t2) { break 1; }
f34($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
f2604(($l2 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = ((unpack('V', $__astroPHP_M, $t3)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t5 = ($l4 === 0);
if ($t5) { break 2; }
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
do {
do {
$t7 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) !== 1);
if ($t8) { break 1; }
f33($l0, ($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t9 = $l5 + 16; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l6 = ord($__astroPHP_M[$t9]);
$t10 = ($l6 === 255);
if ($t10) { break 1; }
do {
do {
do {
$t11 = $l6;
if ($t11 === 0) { break 4; } elseif ($t11 === 1) { break 1; } elseif ($t11 === 2) { break 2; } elseif ($t11 === 3) { break 3; } else { break 4; }
} while (false);
$t12 = $l5 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
f53($l0, ((unpack('V', $__astroPHP_M, $t12)[1]) + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t13 = $l5 + 20; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f51($l0, unpack('V', $__astroPHP_M, $t13)[1]);
break 2;
} while (false);
$t14 = $l5 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
f52($l0, ((unpack('V', $__astroPHP_M, $t14)[1]) + 20) & 0xFFFFFFFF);
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f52($l0, ($l1 + 12) & 0xFFFFFFFF);
do {
$t15 = $l1 + 28; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l3 === 0);
if ($t16) { break 1; }
f71(($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f52($l0, $l1) {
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
f50($l0, $l3);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f53($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 64);
if ($t1) { break 1; }
f33($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

